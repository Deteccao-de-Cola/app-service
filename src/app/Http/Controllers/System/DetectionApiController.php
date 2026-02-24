<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Http\Requests\RetriveAnalyticsRequest;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class DetectionApiController extends Controller
{
    public function jaccard(RetriveAnalyticsRequest $request)
    {
        $this->migrarRespostas($request->examId);

        $lakeSource = DB::table('lake_source')
            ->where('name', 'unb-tcc')
            ->first();

        $response = Http::get(
            'http://detection-service:8000/api/jaccard/compare',
            [
                'examId' => $request->examId,
                'jaccardIndex' => $request->jaccardIndex,
                'sourceId' => $lakeSource->id
            ]
        );

        return $response->json();
    }

    public function damerauLevenshtein(RetriveAnalyticsRequest $request)
    {
        $this->migrarRespostas($request->examId);

        $lakeSource = DB::table('lake_source')
            ->where('name', 'unb-tcc')
            ->first();

        $response = Http::get(
            'http://detection-service:8000/api/damerau_levenshtein/compare',
            [
                'examId' => $request->examId,
                'demearauLevenshteinIndex' => $request->jaccardIndex,
                'sourceId' => $lakeSource->id
            ]
        );

        return $response->json();
    }

    public function migrarRespostas($contestId)
    {
        $lakeSource = DB::table('lake_source')
            ->where('name', 'unb-tcc')
            ->first();

        if (!$lakeSource) {
            $sourceId = DB::table('lake_source')->insertGetId([
                'name' => 'unb-tcc',
                'createdAt' => now(),
                'updatedAt' => now()
            ]);
        } else {
            $sourceId = $lakeSource->id;
        }

        $totalExcluidos = DB::table('respostas_lake')
            ->where('contestId', $contestId)
            ->where('sourceId', $sourceId)
            ->delete();

        $respostasMigradas = DB::table('RESPONDE as r')
            ->join('users as u', 'r.cpf', '=', 'u.cpf')
            ->where('r.idProva', $contestId)
            ->whereNotNull('u.id')
            ->get([
                'r.dataHoraResposta',
                'r.idQuestao',
                'r.resposta',
                'u.id as userId'
            ]);

        $totalInseridos = 0;
        if ($respostasMigradas->isNotEmpty()) {
            /** @phpstan-ignore-next-line */
            $dados = $respostasMigradas->map(function (object $resposta) use ($sourceId, $contestId): array {
                return [
                    'sourceId' => $sourceId,
                    'contestId' => $contestId,
                    'respondidaEm' => $resposta->dataHoraResposta,
                    'itemId' => $resposta->idQuestao,
                    'respostaUsuario' => $resposta->resposta,
                    'userId' => $resposta->userId
                ];
            })->toArray();

            DB::table('respostas_lake')->insert($dados);
            $totalInseridos = count($dados);
        }

        return response()->json([
            'success' => true,
            'message' => 'Migração concluída com sucesso',
            'total_excluidos' => $totalExcluidos,
            'total_inseridos' => $totalInseridos
        ], 200);
    }

    private function recalculateQuestionsLevel(int $contestId){
        //Parêmetros escolhidos 
        // Muito difícil 10% < de acerto
        // Questões difíceis 25% < de acerto 
        // Questões médias 60% < de acerto
        // Questões fáceis 80% >= de acerto

        //Coleta tudo do banco de dados
        //1 - Coleta as questões da prova
        //2 - Coleta as respostas iguais de cada questão (LEFT JOIN)
        //3 - Coleta as questões diferentes de cada questão 
        //4 - Divide um pelo outro 
        //5 - Possu fazer por array ou utilizar um full outer join
        //Verifica na tabela de respostas quantas respostas são igúais às alternativas corretas registrada na tabela de questão
        //Faz a divisão e coleta a porcentagem 

        $questoesProva = DB::table('QUESTAO as q')
            ->join('contem', 'q.idQuestao', '=', 'contem.idQuestao')
            ->where('contem.idProva', $contestId)->get();

        // Total de alunos distintos que participaram da prova
        $totalAlunos = DB::table('RESPONDE')
            ->where('idProva', $contestId)
            ->distinct('cpf')
            ->count('cpf');

        foreach ($questoesProva as $questao) {
            // Alunos que responderam esta questão
            $todas = DB::table('RESPONDE')
                ->where('idProva', $contestId)
                ->where('idQuestao', $questao->idQuestao)
                ->count();

            // Corretas
            $corretas = DB::table('QUESTAO as q')
                ->join('RESPONDE as r', 'q.idQuestao', '=', 'r.idQuestao')
                ->where('r.idQuestao', $questao->idQuestao)
                ->where('r.idProva', $contestId)
                ->whereColumn('q.opcaoCorreta', 'r.resposta')
                ->count();

            // Erradas = responderam mas erraram
            $erradas = $todas - $corretas;

            // Puladas = não há registro em RESPONDE para esta questão
            $puladas = $totalAlunos - $todas;

            $questao->erradas = $erradas;
            $questao->corretas = $corretas;
            $questao->puladas = $puladas;

            $percentualAcerto = ($totalAlunos > 0) ? ($corretas / $totalAlunos) * 100 : 0;

            if ($percentualAcerto < 25) {
                $dificuldade = 'MUITO_DIFICIL';
            } elseif ($percentualAcerto < 50) {
                $dificuldade = 'DIFICIL';
            } elseif ($percentualAcerto < 75) {
                $dificuldade = 'MEDIA';
            } else {
                $dificuldade = 'FACIL';
            }

            $questao->dificuldade = $dificuldade;

            DB::table('QUESTAO')
                ->where('idQuestao', $questao->idQuestao)
                ->update(['dificuldade' => $dificuldade]);
        }
        return $questoesProva; 
    }

    public function comparison(RetriveAnalyticsRequest $request)
    {
        $lakeSource = $this->migrarRespostas($request->examId);
        $recalculateQuesitonsLevel = $this->recalculateQuestionsLevel($request->examId);

        $lakeSource = DB::table('lake_source')
            ->where('name', 'unb-tcc')
            ->first();

        $metric = $request->input('metric', 'both');

        if (!in_array($metric, ['jaccard', 'dl', 'both'])) {
            return response()->json([
                'error' => 'Métrica inválida a métrica deve ser "jaccard", "dl", ou "both"'
            ], 400);
        }

        $response = Http::get(
            'http://detection-service:8000/api/comparison/compare',
            [
                'examId' => $request->examId,
                'sourceId' => $lakeSource->id,
                'metric' => $metric
            ]
        );

        return ['data' => $response->json(), 'contestInfo' => $recalculateQuesitonsLevel];
    }
}

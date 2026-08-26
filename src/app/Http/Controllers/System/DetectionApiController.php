<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Http\Requests\RetriveAnalyticsRequest;
use App\Models\PROVA;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class DetectionApiController extends Controller
{
    // public function jaccard(RetriveAnalyticsRequest $request)
    // {
    //     $this->migrarRespostas($request->examId);

    //     $response = Http::get(
    //         'http://detection-service:8000/api/jaccard/compare',
    //         [
    //             'examId' => $request->examId,
    //             'jaccardIndex' => $request->jaccardIndex,
    //         ]
    //     );

    //     return $response->json();
    // }

    // public function damerauLevenshtein(RetriveAnalyticsRequest $request)
    // {
    //     $this->migrarRespostas($request->examId);

    //     $response = Http::get(
    //         'http://detection-service:8000/api/damerau_levenshtein/compare',
    //         [
    //             'examId' => $request->examId,
    //             'demearauLevenshteinIndex' => $request->jaccardIndex,
    //         ]
    //     );

    //     return $response->json();
    // }

    public function migrarRespostas($contestId)
    {
        $sourceId = 1;

        $totalExcluidos = DB::table('respostas_lake')
            ->where('contestId', $contestId)
            ->where('sourceId', $sourceId)
            ->delete();
        // $totalExcluidos = DB::table('respostas_lake')->delete();

        // $respostasMigradas = DB::table('RESPOSTA as r')
        //     ->join('users as u', 'r.cpf', '=', 'u.cpf')
        //     ->join('APLICACAO_PROVA as ap', 'r.idAplicacao', '=', 'ap.idAplicacao')
        //     ->where('ap.idProva', $contestId)
        //     ->whereNotNull('u.id')
        //     ->whereIn('u.id', function ($query) use ($contestId) {
        //         $query->select('u2.id')
        //             ->from('users as u2')
        //             ->join('RESPOSTA as r2', 'r2.cpf', '=', 'u2.cpf')
        //             ->join('APLICACAO_PROVA as ap2', 'r2.idAplicacao', '=', 'ap2.idAplicacao')
        //             ->where('ap2.idProva', $contestId)
        //             ->groupBy('u2.id')
        //             ->havingRaw('COUNT(DISTINCT r2.idAplicacao) >= 3');
        //     })
        //     ->get([
        //         'r.dataHoraResposta',
        //         'r.idQuestao',
        //         'r.resposta',
        //         'u.id as userId'
        //     ]);
        $respostasMigradas = DB::select("
                SELECT
                    r.dataHoraResposta,
                    r.idQuestao,
                    r.resposta,
                    u.id           AS userId,
                    area.sigla     AS tipoProva,
                    rp.dataHoraFim,
                    p.salvarTempoResposta
                FROM RESPOSTA AS r
                INNER JOIN users AS u
                    ON u.cpf = r.cpf
                INNER JOIN APLICACAO_PROVA AS ap
                    ON ap.idAplicacao = r.idAplicacao
                INNER JOIN AREA_CONHECIMENTO AS area
                    ON area.idArea = ap.idArea
                INNER JOIN realiza_prova AS rp
                    ON rp.idAplicacao = ap.idAplicacao
                AND rp.cpf = r.cpf
                INNER JOIN PROVA AS p
                    ON p.idProva = ap.idProva
                WHERE ap.idProva = ?
                AND u.id IS NOT NULL
            ", [$contestId]);

        $totalInseridos = 0;

        if (!empty($respostasMigradas)) {
            $dados = [];
            foreach ($respostasMigradas as $resposta) {
                $dados[] = [
                    'sourceId' => $sourceId,
                    'contestId' => $contestId,
                    'respondidaEm' => $resposta->dataHoraResposta,
                    'itemId' => $resposta->idQuestao,
                    'respostaUsuario' => $resposta->resposta,
                    'userId' => $resposta->userId,
                    'tipoProva' => $resposta->tipoProva,
                    'dataHoraFim' => $resposta->dataHoraFim,
                ];
            }

            foreach (array_chunk($dados, 1000) as $chunk) {
                DB::table('respostas_lake')->insert($chunk);
            }
            $totalInseridos = count($dados);
        }

        return response()->json([
            'success' => true,
            'message' => 'Migração concluída com sucesso',
            'total_excluidos' => $totalExcluidos,
            'total_inseridos' => $totalInseridos
        ], 200);
    }

    public function comparison(RetriveAnalyticsRequest $request)
    {
        $prova = PROVA::findOrFail($request->examId);

        if ($prova->ultimaAnalise !== null && !$request->boolean('force')) {
            return response($prova->ultimaAnalise, 200)
                ->header('Content-Type', 'application/json');
        }

        $this->migrarRespostas($request->examId);

        $metric = $request->input('metric', 'both');

        $response = Http::timeout(1200)->get(
            'http://detection-service:8000/api/comparison/compare',
            [
                'examId' => $request->examId,
                'metric' => $metric
            ]
        );

        $prova->ultimaAnalise = $response->body();
        $prova->save();

        return response($response->body(), 200)
            ->header('Content-Type', 'application/json');
    }

    public function entregaJaccard(Request $request)
    {
        $response = Http::timeout(300)->get(
            'http://detection-service:8000/api/entrega-jaccard/',
            ['force' => $request->boolean('force') ? 1 : 0]
        );

        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    }

    public function entregaJaccardPermutacao(Request $request)
    {
        $response = Http::timeout(300)->get(
            'http://detection-service:8000/api/entrega-jaccard/permutacao',
            [
                'force' => $request->boolean('force') ? 1 : 0,
                'permutacoes' => $request->input('permutacoes', 2000),
            ]
        );

        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    }

    public function proxyHeatmap(string $filename)
    {
        if (!preg_match('/^[a-zA-Z0-9_\-]+\.png$/', $filename)) {
            abort(404);
        }

        $upstream = Http::timeout(30)->get("http://detection-service:8000/public/{$filename}");

        if (!$upstream->successful()) {
            abort(404);
        }

        return response($upstream->body(), 200)
            ->header('Content-Type', $upstream->header('Content-Type'));
    }

    public function importarCSV(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string',
            'periodo' => 'required|in:matutino,vespertino',
            'semestre' => 'required|string',
            'turma_ano' => 'required|integer|in:1,2,3',
            'grupo' => 'nullable|string',
            'arquivo_cod' => 'nullable|file|mimes:csv,txt',
            'arquivo_cn' => 'nullable|file|mimes:csv,txt',
            'arquivo_hum' => 'nullable|file|mimes:csv,txt',
            'arquivo_mat' => 'nullable|file|mimes:csv,txt',
        ]);

        $http = Http::timeout(120)->asMultipart();

        foreach (['arquivo_cod', 'arquivo_cn', 'arquivo_hum', 'arquivo_mat'] as $campo) {
            if ($request->hasFile($campo)) {
                $arquivo = $request->file($campo);
                $http = $http->attach(
                    $campo,
                    file_get_contents($arquivo->getRealPath()),
                    $arquivo->getClientOriginalName()
                );
            }
        }

        $response = $http->post('http://detection-service:8000/api/importacao/importar', [
            'titulo' => $request->input('titulo'),
            'periodo' => $request->input('periodo'),
            'semestre' => $request->input('semestre'),
            'turma_ano' => $request->input('turma_ano'),
            'grupo' => $request->input('grupo', ''),
        ]);

        return response()->json($response->json(), $response->status());
    }
}

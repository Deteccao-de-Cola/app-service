<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Http\Requests\RetriveAnalyticsRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class DetectionApiController extends Controller
{
    public function jaccard(RetriveAnalyticsRequest $request)
    {
        $this->migrarRespostas($request->examId);

        $response = Http::get(
            'http://detection-service:8000/api/jaccard/compare',
            [
                'examId' => $request->examId,
                'jaccardIndex' => $request->jaccardIndex,
            ]
        );

        return $response->json();
    }

    public function damerauLevenshtein(RetriveAnalyticsRequest $request)
    {
        $this->migrarRespostas($request->examId);

        $response = Http::get(
            'http://detection-service:8000/api/damerau_levenshtein/compare',
            [
                'examId' => $request->examId,
                'demearauLevenshteinIndex' => $request->jaccardIndex,
            ]
        );

        return $response->json();
    }

    public function migrarRespostas($contestId)
    {
        $sourceId = 1;

        // $totalExcluidos = DB::table('respostas_lake')
        //     ->where('contestId', $contestId)
        //     ->where('sourceId', $sourceId)
        //     ->delete();
        $totalExcluidos = DB::table('respostas_lake')->delete();

        $respostasMigradas = DB::table('RESPONDE as r')
            ->join('users as u', 'r.cpf', '=', 'u.cpf')
            ->join('APLICACAO_PROVA as ap', 'r.idAplicacao', '=', 'ap.idAplicacao')
            ->where('ap.idProva', $contestId)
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
        $this->migrarRespostas($request->examId);

        $metric = $request->input('metric', 'both');

        if (!in_array($metric, ['jaccard', 'dl', 'both', 'kmeans'])) {
            return response()->json([
                'error' => 'Métrica inválida a métrica deve ser "jaccard", "dl", "both" ou "kmeans"'
            ], 400);
        }

        $response = Http::timeout(1200)->get(
            'http://detection-service:8000/api/comparison/compare',
            [
                'examId' => $request->examId,
                'metric' => $metric
            ]
        );

        return $response->json();
    }
}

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

    public function comparison(RetriveAnalyticsRequest $request)
    {
        $this->migrarRespostas($request->examId);

        $lakeSource = DB::table('lake_source')
            ->where('name', 'unb-tcc')
            ->first();

        $metric = $request->input('metric', 'both');

        if (!in_array($metric, ['jaccard', 'dl', 'both'])) {
            return response()->json([
                'error' => 'Métrica inválida a métrica deve ser "jaccard", "dl", ou "both"'
            ], 400);
        }

        $response = Http::timeout(800)->get(
            'http://detection-service:8000/api/comparison/compare',
            [
                'examId' => $request->examId,
                'sourceId' => $lakeSource->id,
                'metric' => $metric
            ]
        );

        return $response->json();
    }
}

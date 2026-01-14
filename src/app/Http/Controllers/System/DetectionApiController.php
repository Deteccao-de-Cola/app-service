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
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } else {
            $sourceId = $lakeSource->id;
        }


        $totalExcluidos = DB::table('respostas_lake')
            ->where('contest_id', $contestId)
            ->where('source_id', $sourceId)
            ->delete();

        $respostasMigradas = DB::table('RESPONDE as r')
            ->leftJoin('users as u', 'r.cpf', '=', 'u.cpf')
            ->select(
                DB::raw($sourceId . ' as source_id'),
                DB::raw($contestId . ' as contest_id'),
                'r.dataHoraResposta as respondida_em',
                'r.idQuestao as item_id',
                'r.resposta as resposta_usuario',
                'u.id as user_id'
            )
            ->whereNotNull('u.id')
            ->get();

        $totalInseridos = 0;

        foreach ($respostasMigradas as $resposta) {
            DB::table('respostas_lake')->insert([
                'source_id' => $resposta->source_id,
                'contest_id' => $resposta->contest_id,
                'respondida_em' => $resposta->respondida_em,
                'item_id' => $resposta->item_id,
                'resposta_usuario' => $resposta->resposta_usuario,
                'user_id' => $resposta->user_id
            ]);
            $totalInseridos++;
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
                'error' => 'Invalid metric parameter. Must be "jaccard", "dl", or "both"'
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

        return $response->json();
    }
}

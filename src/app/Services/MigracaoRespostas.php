<?php

namespace App\Services;
use Illuminate\Support\Facades\DB;

class MigracaoRespostas
{
    public static function execute(int $contestId):void
    {
        $sourceId = 1;

        $respostasMigradas =  DB::select("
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
        
        $dados = [];

        if (!empty($respostasMigradas)) {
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
        }


        DB::transaction(function () use ($contestId, $sourceId, $dados) {
            DB::table('respostas_lake')
            ->where('contestId', $contestId)
            ->where('sourceId', $sourceId)
            ->delete();

            foreach (array_chunk($dados, 1000) as $chunk) {
                DB::table('respostas_lake')->insert($chunk);
            }
        });
    }
}
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProvaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->idProva,
            'titulo'              => $this->titulo,
            'anoAplicacao'        => $this->anoAplicacao,
            'serie'               => $this->serie,
            'periodo'             => $this->periodo,
            'bimestre'            => $this->bimestre,
            'turmas'              => $this->whenLoaded('turmas', fn () => $this->turmas->pluck('letra')),
            'tempoMaximo'         => $this->tempoMaximo,
            'salvarTempoResposta' => (bool) $this->salvarTempoResposta,
            'aplicacoes'          => AplicacaoProvaResource::collection($this->whenLoaded('aplicacoes')),
            'questoes'            => QuestaoResource::collection($this->whenLoaded('questoes')),
        ];
    }
}

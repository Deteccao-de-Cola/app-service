<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class QuestaoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->idQuestao,
            'descricao' => strip_tags(html_entity_decode($this->descricao ?? '', ENT_QUOTES, 'UTF-8')),
            'observacao' => strip_tags(html_entity_decode($this->observacao ?? '', ENT_QUOTES, 'UTF-8')),
            'dificuldade' => $this->dificuldade,
            'areaConhecimento' => $this->areaConhecimento,
            'provas' => ProvaResource::collection($this->whenLoaded('provas')),
            'alternativas' => AlternativaResource::collection($this->whenLoaded('alternativas')),
            'respostas' => RespostaResource::collection($this->whenLoaded('respostas')),
        ];
    }
}

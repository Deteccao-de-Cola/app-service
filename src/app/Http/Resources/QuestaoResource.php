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
            'nome' => strip_tags(html_entity_decode($this->nome ?? '', ENT_QUOTES, 'UTF-8')),
            'descricao' => strip_tags(html_entity_decode($this->descricao ?? '', ENT_QUOTES, 'UTF-8')),
            'opcaoCorreta' => $this->when(
                Auth::check() && Auth::user()->hasAnyPermission(['create questao', 'update questao']),
                $this->opcaoCorreta
            ),
            'idProva' => $this->idProva,
            'prova' => new ProvaResource($this->whenLoaded('prova')),
            'alternativas' => AlternativaResource::collection($this->whenLoaded('alternativas')),
            'responde' => RespondeResource::collection($this->whenLoaded('responde')),
        ];
    }
}

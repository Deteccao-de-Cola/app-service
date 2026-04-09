<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlternativaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->idAlternativa,
            'descricao' => $this->descricao,
            'idQuestao' => $this->idQuestao,
            'alternativaCorreta' => (bool) $this->alternativaCorreta,
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AplicacaoProvaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->idAplicacao,
            'idProva'        => $this->idProva,
            'tipo'           => $this->tipo,
            'dataHoraInicio' => $this->dataHoraInicio?->format('Y-m-d H:i:s'),
            'dataHoraFim'    => $this->dataHoraFim?->format('Y-m-d H:i:s'),
        ];
    }
}

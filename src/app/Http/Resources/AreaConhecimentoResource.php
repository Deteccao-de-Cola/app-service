<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AreaConhecimentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->idArea,
            'sigla' => $this->sigla,
            'nome' => $this->nome,
        ];
    }
}

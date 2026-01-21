<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class RespondeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'cpf' => $this->cpf,
            'idQuestao' => $this->idQuestao,
            'idProva' => $this->idProva,
            'resposta' => $this->resposta,
            'dataHoraResposta' => $this->dataHoraResposta ? Carbon::parse($this->dataHoraResposta)->format('Y-m-d H:i:s') : null,
        ];
    }
}

<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProvaAnswerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'idProva' => $this->idProva,
            'titulo' => $this->titulo,
            'tempoMaximo' => $this->tempoMaximo,
            'dataHoraAplicacao' => $this->dataHoraAplicacao ? Carbon::parse($this->dataHoraAplicacao)->format('Y-m-d') : null,
            'dataHoraInicio' => $this->dataHoraInicio ? Carbon::parse($this->dataHoraInicio)->format('Y-m-d H:i:s') : null,
            'dataHoraFim' => $this->dataHoraFim ? Carbon::parse($this->dataHoraFim)->format('Y-m-d H:i:s') : null,
            'answered_count' => $this->answered_count ?? 0,
            'corrects_count' => $this->corrects_count ?? 0,
        ];
    }
}

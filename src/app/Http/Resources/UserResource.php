<?php

namespace App\Http\Resources;

use App\Http\Resources\ProfessorResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'cpf' => $this->cpf,
            'dataNascimento' => $this->dataNascimento,
            'status' => $this->status,
            'lastIpAddress' => $this->lastIpAddress,
            'email_verified_at' => Carbon::parse($this->email_verified_at)->format('Y-m-d H:i:s'),
            'fotoPerfil' => $this->fotoPerfil,
            'aluno' => [],
            'professor' => []

        ];
    }
}

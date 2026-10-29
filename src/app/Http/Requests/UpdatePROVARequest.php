<?php

namespace App\Http\Requests;

/**
 * Mesmas regras da criação; só a checagem de conflito de turmas ignora a própria prova.
 */
class UpdatePROVARequest extends StorePROVARequest
{
    protected function idProvaEmEdicao(): ?int
    {
        return $this->route('Prova')->idProva ?? (int) $this->route('Prova');
    }
}

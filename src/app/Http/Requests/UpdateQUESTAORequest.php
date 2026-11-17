<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQUESTAORequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => 'sometimes|required|string',
            'observacao' => 'sometimes|required|string',
            'idProva' => 'sometimes|nullable|integer|exists:PROVA,idProva',
            'dificuldade' => 'sometimes|nullable|in:FACIL,MEDIA,DIFICIL,MUITO_DIFICIL',
            'areaConhecimento' => 'sometimes|required|exists:AREA_CONHECIMENTO,sigla',
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'O campo Descrição da Questão é obrigatório.',
            'descricao.string' => 'O campo Descrição da Questão deve ser um texto.',

            'observacao.required' => 'O campo Observação da Questão é obrigatório.',
            'observacao.string' => 'O campo Observação da Questão deve ser um texto.',

            'dificuldade.in' => 'O campo Dificuldade deve ser um dos valores: FACIL, MEDIA, DIFICIL, MUITO_DIFICIL.',
            'areaConhecimento.required' => 'O campo Área de Conhecimento é obrigatório.',
            'areaConhecimento.exists' => 'A Área de Conhecimento informada não existe.',
        ];
    }
}

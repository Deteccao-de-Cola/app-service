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
            'nome' => 'sometimes|required|string',
            'descricao' => 'sometimes|nullable|string',
            'idProva' => 'sometimes|nullable|integer|exists:PROVA,idProva',
            'dificuldade' => 'sometimes|nullable|in:FACIL,MEDIA,DIFICIL,MUITO_DIFICIL',
            'areaConhecimento' => 'sometimes|nullable|in:CN,COD,HUM,MAT',
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'O campo Nome da Questão é obrigatório.',
            'nome.string' => 'O campo Nome da Questão deve ser um texto.',
            'nome.max' => 'O campo Nome da Questão deve ter no máximo :max caracteres.',

            'descricao.required' => 'O campo Descrição da Questão é obrigatório.',
            'descricao.string' => 'O campo Descrição da Questão deve ser um texto.',

            'dificuldade.in' => 'O campo Dificuldade deve ser um dos valores: FACIL, MEDIA, DIFICIL, MUITO_DIFICIL.',
            'areaConhecimento.in' => 'O campo Área de Conhecimento deve ser um dos valores: CN, COD, HUM, MAT.',
        ];
    }
}

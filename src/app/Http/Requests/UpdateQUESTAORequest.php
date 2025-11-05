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
            'nome' => 'sometimes|required|string|max:255',
            'descricao' => 'sometimes|required|string',
            'opcaoCorreta' => 'sometimes|required|integer',
            'idProva' => 'sometimes|required|integer|exists:PROVA,idProva',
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
            
            'opcaoCorreta.required' => 'O campo Opção Correta é obrigatório.',
            'opcaoCorreta.integer' => 'O campo Opção Correta deve ser um número inteiro.',
            
            'idProva.required' => 'O campo ID da Prova é obrigatório.',
            'idProva.integer' => 'O campo ID da Prova deve ser um número inteiro.',
            'idProva.exists' => 'A Prova selecionada não existe.',
        ];
    }
}
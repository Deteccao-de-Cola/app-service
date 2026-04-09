<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePROVARequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo'              => 'required|string|max:100|unique:PROVA,titulo',
            'tempoMaximo'         => 'nullable|integer|min:1',
            'salvarTempoResposta' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'O título da prova é obrigatório.',
            'titulo.string' => 'O título deve ser um texto válido.',
            'titulo.max' => 'O título não pode ter mais que 100 caracteres.',
            'titulo.unique' => 'Já existe uma prova com este título.',
            'tempoMaximo.integer' => 'O tempo máximo deve ser um número inteiro.',
            'tempoMaximo.min'     => 'O tempo máximo deve ser no mínimo 1 minuto.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'titulo'      => 'título',
            'tempoMaximo' => 'tempo máximo',
        ];
    }
}

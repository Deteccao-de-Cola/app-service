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
            'titulo' => 'required|string|max:100|unique:PROVA,titulo',
            'tempoMaximo' => 'nullable|integer|min:1',
            'dataHoraAplicacao' => 'nullable|date',
            'dataHoraInicio' => 'nullable|date',
            'dataHoraFim' => 'nullable|date|after_or_equal:dataHoraInicio',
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
            'tempoMaximo.min' => 'O tempo máximo deve ser no mínimo 1 minuto.',
            'dataHoraAplicacao.date' => 'A data de aplicação deve ser uma data válida.',
            'dataHoraInicio.date' => 'A data de início deve ser uma data válida.',
            'dataHoraFim.date' => 'A data de fim deve ser uma data válida.',
            'dataHoraFim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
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
            'titulo' => 'título',
            'tempoMaximo' => 'tempo máximo',
            'dataHoraAplicacao' => 'data de aplicação',
            'dataHoraInicio' => 'data de início',
            'dataHoraFim' => 'data de fim',
        ];
    }
}

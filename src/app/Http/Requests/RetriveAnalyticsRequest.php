<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class RetriveAnalyticsRequest
 *
 * @property int $examId
 * @property mixed $jaccardIndex
 *
 * @package App\Http\Requests
 */
class RetriveAnalyticsRequest extends FormRequest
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
            'examId' => 'required|int',
            'jaccardIndex' => 'nullable',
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
            'examId.required' => 'O id da prova é obrigatório',
            'examId.integer' => 'O id da prova deve ser um número inteiro.',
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
            'examId' => 'id do exame',
            'jaccardIndex' => 'indice de corte de jaccard',
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\PROVA;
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
            'anoAplicacao'        => 'required|integer|between:2000,2100',
            'serie'               => 'required|in:1,2,3',
            'periodo'             => 'required|in:matutino,vespertino',
            'bimestre'            => 'required|in:1B,2B',
            'turmas'              => 'required|array|min:1',
            'turmas.*'            => 'distinct|regex:/^[A-X]$/',
            'tempoMaximo'         => 'nullable|integer|min:1',
            'salvarTempoResposta' => 'nullable|boolean',
        ];
    }

    /**
     * Mesma regra do import: provas do mesmo ano, série, período e bimestre não dividem turma.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $conflito = PROVA::conflitoDeTurmas($this->all(), $this->idProvaEmEdicao());
            if ($conflito) {
                $validator->errors()->add('turmas', $conflito);
            }
        });
    }

    /**
     * Prova que a checagem de conflito deve ignorar: nenhuma na criação.
     */
    protected function idProvaEmEdicao(): ?int
    {
        return null;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'anoAplicacao.required' => 'O ano de aplicação é obrigatório.',
            'anoAplicacao.between'  => 'O ano de aplicação deve estar entre 2000 e 2100.',
            'serie.in'              => 'A série deve ser 1, 2 ou 3.',
            'periodo.in'            => 'O período deve ser matutino ou vespertino.',
            'bimestre.in'           => 'O bimestre deve ser 1B ou 2B.',
            'turmas.required'       => 'Selecione ao menos uma turma.',
            'turmas.min'            => 'Selecione ao menos uma turma.',
            'turmas.*.regex'        => 'As turmas devem ser letras de A a X.',
            'turmas.*.distinct'     => 'Uma turma foi informada mais de uma vez.',
            'tempoMaximo.integer'   => 'O tempo máximo deve ser um número inteiro.',
            'tempoMaximo.min'       => 'O tempo máximo deve ser no mínimo 1 minuto.',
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
            'anoAplicacao' => 'ano de aplicação',
            'serie'        => 'série',
            'periodo'      => 'período',
            'bimestre'     => 'bimestre',
            'turmas'       => 'turmas',
            'tempoMaximo'  => 'tempo máximo',
        ];
    }
}

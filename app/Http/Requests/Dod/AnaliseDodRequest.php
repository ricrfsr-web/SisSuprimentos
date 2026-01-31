<?php

namespace App\Http\Requests\Dod;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para análise de DOD pelo Gestor
 * 
 * Validações:
 * - Status obrigatório (pendente, deferido, indeferido)
 * - Observação obrigatória se indeferido
 */
class AnaliseDodRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('analyze', $this->route('dod'));
    }

    public function rules()
    {
        return [
            'status' => 'required|in:pendente,deferido,indeferido',
            'observacao' => 'required_if:status,indeferido|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'Status obrigatório.',
            'status.in' => 'Status inválido. Opções: pendente, deferido ou indeferido.',
            'observacao.required_if' => 'Observação obrigatória ao indeferir DOD.',
            'observacao.max' => 'Observação não pode exceder 500 caracteres.',
        ];
    }
}

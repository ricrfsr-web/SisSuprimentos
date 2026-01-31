<?php

namespace App\Http\Requests\Suprimento;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para atualização de Status do Suprimento
 * 
 * Validações:
 * - Status obrigatório e válido
 */
class UpdateStatusSuprimentoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('updateStatus', $this->route('suprimento'));
    }

    public function rules()
    {
        return [
            'status' => 'required|in:novo,ativo,em_execucao,em_prestacao,finalizado',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'Status obrigatório.',
            'status.in' => 'Status inválido. Opções: novo, ativo, em_execucao, em_prestacao ou finalizado.',
        ];
    }
}

<?php

namespace App\Http\Requests\Prestacao;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para aprovação/rejeição de Prestação de Contas
 * 
 * Validações:
 * - Ação obrigatória (aprovar/rejeitar)
 * - Observação obrigatória se rejeitar
 */
class AprovarPrestacaoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('approve', $this->route('prestacao'));
    }

    public function rules()
    {
        return [
            'acao' => 'required|in:aprovar,rejeitar',
            'observacao' => 'required_if:acao,rejeitar|nullable|string|max:1000',
        ];
    }

    public function messages()
    {
        return [
            'acao.required' => 'Ação obrigatória.',
            'acao.in' => 'Ação inválida. Opções: aprovar ou rejeitar.',
            'observacao.required_if' => 'Observação obrigatória ao rejeitar prestação.',
            'observacao.max' => 'Observação não pode exceder 1000 caracteres.',
        ];
    }
}

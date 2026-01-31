<?php

namespace App\Http\Requests\Suprimento;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para edição de Solicitação do Suprimento
 * 
 * Validações:
 * - Dados do proponente obrigatórios
 * - Dados do suprido obrigatórios
 * - Valores numéricos positivos
 */
class EditSolicitacaoSuprimentoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('editSolicitacao', $this->route('suprimento'));
    }

    public function rules()
    {
        return [
            'proponente_nome' => 'required|string|max:255',
            'proponente_cpf' => 'required|string|max:14',
            'proponente_siape' => 'nullable|string|max:20',
            'proponente_cargo' => 'required|string|max:255',
            'proponente_setor' => 'required|string|max:255',
            'proponente_ramal' => 'nullable|string|max:20',
            'suprido_nome' => 'required|string|max:255',
            'suprido_cpf' => 'required|string|max:14',
            'suprido_siape' => 'nullable|string|max:20',
            'suprido_cargo' => 'required|string|max:255',
            'suprido_setor' => 'required|string|max:255',
            'suprido_ramal' => 'nullable|string|max:20',
            'prazo_dias' => 'required|integer|min:1',
            'justificativa_prazo' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'proponente_nome.required' => 'Nome do proponente obrigatório.',
            'proponente_cpf.required' => 'CPF do proponente obrigatório.',
            'proponente_cargo.required' => 'Cargo do proponente obrigatório.',
            'proponente_setor.required' => 'Setor do proponente obrigatório.',
            'suprido_nome.required' => 'Nome do suprido obrigatório.',
            'suprido_cpf.required' => 'CPF do suprido obrigatório.',
            'suprido_cargo.required' => 'Cargo do suprido obrigatório.',
            'suprido_setor.required' => 'Setor do suprido obrigatório.',
            'prazo_dias.required' => 'Prazo obrigatório.',
            'prazo_dias.integer' => 'Prazo deve ser um número inteiro.',
            'prazo_dias.min' => 'Prazo deve ser no mínimo 1 dia.',
        ];
    }
}

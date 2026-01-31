<?php

namespace App\Http\Requests\Suprimento;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para criação de Suprimento
 * 
 * Validações:
 * - Dados do proponente obrigatórios
 * - Dados do suprido obrigatórios
 * - Valores numéricos positivos
 * - Prazo de dias válido
 */
class StoreSuprimentoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('create', \App\Models\Suprimento::class);
    }

    public function rules()
    {
        return [
            'proponente_nome' => 'required|string|max:255',
            'proponente_cpf' => 'nullable|string|max:14',
            'proponente_siape' => 'nullable|string|max:20',
            'proponente_cargo' => 'required|string|max:255',
            'proponente_setor' => 'nullable|string|max:255',
            'proponente_ramal' => 'nullable|string|max:50',
            'suprido_nome' => 'required|string|max:255',
            'suprido_cpf' => 'nullable|string|max:14',
            'suprido_siape' => 'nullable|string|max:20',
            'suprido_cargo' => 'required|string|max:255',
            'suprido_setor' => 'nullable|string|max:255',
            'suprido_ramal' => 'nullable|string|max:50',
            'valor_material' => 'nullable|numeric|min:0',
            'valor_servicos' => 'nullable|numeric|min:0',
            'valor_transporte' => 'nullable|numeric|min:0',
            'prazo_dias' => 'required|in:60,90',
            'justificativa_prazo' => 'required_if:prazo_dias,90|nullable|string|max:1000',
        ];
    }

    public function messages()
    {
        return [
            'proponente_nome.required' => 'Nome do proponente obrigatório.',
            'proponente_cargo.required' => 'Cargo do proponente obrigatório.',
            'suprido_nome.required' => 'Nome do suprido obrigatório.',
            'suprido_cargo.required' => 'Cargo do suprido obrigatório.',
            'prazo_dias.required' => 'Prazo obrigatório.',
            'prazo_dias.in' => 'Prazo deve ser 60 ou 90 dias.',
            'justificativa_prazo.required_if' => 'Justificativa obrigatória para prazo de 90 dias.',
            'justificativa_prazo.max' => 'Justificativa não pode exceder 1000 caracteres.',
            'valor_material.numeric' => 'Valor de material deve ser numérico.',
            'valor_servicos.numeric' => 'Valor de serviços deve ser numérico.',
            'valor_transporte.numeric' => 'Valor de transporte deve ser numérico.',
        ];
    }
}

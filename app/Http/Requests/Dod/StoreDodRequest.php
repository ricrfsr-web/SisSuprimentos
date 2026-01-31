<?php

namespace App\Http\Requests\Dod;

use App\Models\Dod;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para criação de DOD (Documento de Origem Dupla)
 * 
 * Validações:
 * - Descrição obrigatória
 * - Valor positivo
 * - Data de entrega no futuro
 */
class StoreDodRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('create', Dod::class);
    }

    public function rules()
    {
        return [
            'suprimento_id' => 'required|exists:suprimentos,id',
            'descricao' => 'required|string|max:500',
            'valor' => 'required|numeric|min:0.01|max:999999.99',
            'data_entrega' => 'required|date|after:today',
            'urgencia' => 'nullable|in:normal,urgente',
        ];
    }

    public function messages()
    {
        return [
            'suprimento_id.required' => 'Suprimento obrigatório.',
            'suprimento_id.exists' => 'Suprimento não encontrado.',
            'descricao.required' => 'Descrição do DOD obrigatória.',
            'descricao.max' => 'Descrição não pode exceder 500 caracteres.',
            'valor.required' => 'Valor obrigatório.',
            'valor.numeric' => 'Valor deve ser numérico.',
            'valor.min' => 'Valor deve ser maior que 0,01.',
            'valor.max' => 'Valor não pode exceder 999.999,99.',
            'data_entrega.required' => 'Data de entrega obrigatória.',
            'data_entrega.date' => 'Data de entrega inválida.',
            'data_entrega.after' => 'Data de entrega deve ser no futuro.',
            'urgencia.in' => 'Urgência inválida. Use: normal ou urgente.',
        ];
    }
}

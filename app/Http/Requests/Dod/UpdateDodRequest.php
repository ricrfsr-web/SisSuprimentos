<?php

namespace App\Http\Requests\Dod;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para edição de DOD
 * 
 * Validações:
 * - Descrição obrigatória
 * - Valor positivo
 * - Data de entrega no futuro (ou igual a hoje se já foi criado)
 */
class UpdateDodRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('edit', $this->route('dod'));
    }

    public function rules()
    {
        return [
            'descricao' => 'required|string|max:500',
            'valor' => 'required|numeric|min:0.01|max:999999.99',
            'data_entrega' => 'required|date|after_or_equal:today',
            'urgencia' => 'nullable|in:normal,urgente',
        ];
    }

    public function messages()
    {
        return [
            'descricao.required' => 'Descrição do DOD obrigatória.',
            'descricao.max' => 'Descrição não pode exceder 500 caracteres.',
            'valor.required' => 'Valor obrigatório.',
            'valor.numeric' => 'Valor deve ser numérico.',
            'valor.min' => 'Valor deve ser maior que 0,01.',
            'valor.max' => 'Valor não pode exceder 999.999,99.',
            'data_entrega.required' => 'Data de entrega obrigatória.',
            'data_entrega.date' => 'Data de entrega inválida.',
            'data_entrega.after_or_equal' => 'Data de entrega deve ser hoje ou no futuro.',
            'urgencia.in' => 'Urgência inválida. Use: normal ou urgente.',
        ];
    }
}

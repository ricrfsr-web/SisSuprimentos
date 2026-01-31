<?php

namespace App\Http\Requests\Dod\Compra;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para atualização de Compra em DOD
 * 
 * Validações:
 * - Valor real obrigatório
 * - Data de compra obrigatória (não futura)
 * - Fornecedor obrigatório
 */
class UpdateDodCompraRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('manageCompra', $this->route('dod'));
    }

    public function rules()
    {
        return [
            'valor_real' => 'required|numeric|min:0.01|max:999999.99',
            'data_compra' => 'required|date|before_or_equal:today',
            'fornecedor' => 'required|string|max:255',
            'nota_fiscal' => 'nullable|string|max:100',
            'observacoes' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'valor_real.required' => 'Valor da compra obrigatório.',
            'valor_real.numeric' => 'Valor deve ser numérico.',
            'valor_real.min' => 'Valor deve ser maior que 0,01.',
            'valor_real.max' => 'Valor não pode exceder 999.999,99.',
            'data_compra.required' => 'Data de compra obrigatória.',
            'data_compra.date' => 'Data de compra inválida.',
            'data_compra.before_or_equal' => 'Data de compra não pode ser no futuro.',
            'fornecedor.required' => 'Fornecedor obrigatório.',
            'fornecedor.max' => 'Nome do fornecedor não pode exceder 255 caracteres.',
            'nota_fiscal.max' => 'Número da nota fiscal não pode exceder 100 caracteres.',
            'observacoes.max' => 'Observações não podem exceder 500 caracteres.',
        ];
    }
}

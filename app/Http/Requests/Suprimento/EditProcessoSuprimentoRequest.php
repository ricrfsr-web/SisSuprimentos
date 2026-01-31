<?php

namespace App\Http\Requests\Suprimento;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para edição de Processo do Suprimento
 * 
 * Validações:
 * - Processo MAE obrigatório
 * - Datas obrigatórias e válidas
 */
class EditProcessoSuprimentoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('editProcesso', $this->route('suprimento'));
    }

    public function rules()
    {
        return [
            'processo_mae' => 'required|string|max:255',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio',
            'prazo_prestacao' => 'required|date',
        ];
    }

    public function messages()
    {
        return [
            'processo_mae.required' => 'Processo MAE obrigatório.',
            'processo_mae.max' => 'Processo MAE não pode exceder 255 caracteres.',
            'data_inicio.required' => 'Data de início obrigatória.',
            'data_inicio.date' => 'Data de início inválida.',
            'data_fim.required' => 'Data de término obrigatória.',
            'data_fim.date' => 'Data de término inválida.',
            'data_fim.after_or_equal' => 'Data de término deve ser igual ou após a data de início.',
            'prazo_prestacao.required' => 'Prazo de prestação obrigatório.',
            'prazo_prestacao.date' => 'Prazo de prestação inválido.',
        ];
    }
}

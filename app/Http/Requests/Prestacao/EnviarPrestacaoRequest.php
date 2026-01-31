<?php

namespace App\Http\Requests\Prestacao;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para envio de Prestação para Conformidade
 * 
 * Validações:
 * - Nenhuma validação específica (apenas authorize na Fase 3E)
 */
class EnviarPrestacaoRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('enviarParaConformidade', $this->route('prestacao'));
    }

    public function rules()
    {
        return [];
    }
}

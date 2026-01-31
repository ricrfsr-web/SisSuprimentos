<?php

namespace App\Http\Requests\Dod;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para devolvição de DOD entre perfis
 * 
 * Validações:
 * - Motivo obrigatório
 * - Destinatário obrigatório
 */
class ReturnDodRequest extends FormRequest
{
    public function authorize()
    {
        $dod = $this->route('dod');
        $destinatario = $this->input('destinatario');
        
        if ($destinatario === 'demandante') {
            return $this->user()->can('returnToDemandante', $dod);
        } elseif ($destinatario === 'dicom') {
            return $this->user()->can('returnToDicom', $dod);
        } elseif ($destinatario === 'gestor') {
            return $this->user()->can('returnToGestor', $dod);
        }
        
        return false;
    }

    public function rules()
    {
        return [
            'motivo' => 'required|string|max:500',
            'destinatario' => 'required|string|in:demandante,gestor',
        ];
    }

    public function messages()
    {
        return [
            'motivo.required' => 'Motivo da devolução obrigatório.',
            'motivo.max' => 'Motivo não pode exceder 500 caracteres.',
            'destinatario.required' => 'Destinatário obrigatório.',
            'destinatario.in' => 'Destinatário deve ser: demandante ou gestor.',
        ];
    }
}

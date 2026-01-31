<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesquisaPreco extends Model
{
    protected $table = 'pesquisa_precos';

    protected $fillable = [
        'dod_item_id',
        'cnpj_fornecedor',
        'nome_fornecedor',
        'preco_unitario',
        'observacao',
        'tipo_compra',
        'forma_pagamento',
        'emite_nota_fiscal',
        'justificativa_sem_nf',
        'tipo_compra_online_info',
        'justificativa_saque_motivo',
        'justificativa_saque_descricao',
    ];

    protected $casts = [
        'preco_unitario' => 'decimal:2',
    ];

    /**
     * Relacionamento com DodItem
     */
    public function dodItem()
    {
        return $this->belongsTo(DodItem::class, 'dod_item_id');
    }

    /**
     * Formata CNPJ
     */
    public function getCnpjFormatadoAttribute()
    {
        $cnpj = preg_replace('/\D/', '', $this->cnpj_fornecedor);
        return preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $cnpj);
    }
}

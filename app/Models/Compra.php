<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $fillable = [
        'dod_item_id',
        'quantidade_comprada',
        'fornecedor_cnpj',
        'fornecedor_nome',
        'data_compra',
        'valor_real',
        'nf_numero',
        'nf_arquivo',
        'atestado',
        'atestado_por',
        'atestado_em',
        'observacao_ateste',
    ];

    protected $casts = [
        'data_compra' => 'date',
        'atestado' => 'boolean',
        'atestado_em' => 'datetime',
    ];

    /**
     * Get the dod item that owns the compra.
     */
    public function dodItem()
    {
        return $this->belongsTo(DodItem::class);
    }

    /**
     * Get the user who attested this compra.
     */
    public function atestadoPor()
    {
        return $this->belongsTo(User::class, 'atestado_por');
    }
}
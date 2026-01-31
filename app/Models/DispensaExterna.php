<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DispensaExterna extends Model
{
    use HasFactory;

    protected $table = 'dispensas_externas';

    protected $fillable = [
        'numero_dispensa',
        'ano',
        'objeto',
        'valor_total',
        'fornecedor',
        'cnpj_fornecedor',
        'data_compra',
        'tipo_pdm_pds',
        'codigo_pdm_pds',
    ];

    protected $casts = [
        'valor_total' => 'decimal:2',
        'data_compra' => 'date',
    ];
}

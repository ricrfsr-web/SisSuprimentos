<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Saldo extends Model
{
    use HasFactory;

    protected $fillable = [
        'suprimento_id',
        'natureza_despesa',
        'valor_total',
        'valor_bloqueado',
        'valor_executado',
        'numero_empenho',
        'data_emissao',
    ];

    // Calcula quanto dinheiro sobra para novos DODs
    public function getDisponivelAttribute()
    {
        return $this->valor_total - $this->valor_bloqueado - $this->valor_executado;
    }

    public function suprimento()
    {
        return $this->belongsTo(Suprimento::class);
    }
}

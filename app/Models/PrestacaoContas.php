<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrestacaoContas extends Model
{
    use HasFactory;

    protected $fillable = [
        'suprimento_id',
        'dod_id',
        'valor_total',
        'status',
    ];

    public function suprimento()
    {
        return $this->belongsTo(Suprimento::class);
    }

    public function conformidadeAnalise()
    {
        return $this->hasOne(ConformidadeAnalise::class, 'prestacao_id');
    }

    public function dod()
    {
        return $this->belongsTo(Dod::class, 'dod_id');
    }

    public function dods()
    {
        return $this->belongsToMany(Dod::class, 'prestacao_dod', 'prestacao_id', 'dod_id')
                    ->withPivot(['valor_incluido','observacao'])
                    ->withTimestamps();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConformidadeAnalise extends Model
{
    use HasFactory;

    protected $fillable = [
        'prestacao_id',
        'user_id',
        'resultado',
        'observacao',
    ];

    public function prestacaoContas()
    {
        return $this->belongsTo(PrestacaoContas::class, 'prestacao_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConformidadeObservacao extends Model
{
    protected $table = 'conformidade_observacoes';

    protected $fillable = [
        'suprimento_id',
        'user_id',
        'observacao',
        'tipo',
        'visivel_suprido',
    ];

    protected $casts = [
        'visivel_suprido' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function suprimento()
    {
        return $this->belongsTo(Suprimento::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

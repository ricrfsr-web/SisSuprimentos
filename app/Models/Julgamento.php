<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Julgamento extends Model
{
    protected $table = 'julgamentos';

    protected $fillable = [
        'suprimento_id',
        'julgador_id',
        'decisao',
        'observacao',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function suprimento()
    {
        return $this->belongsTo(Suprimento::class);
    }

    public function julgador()
    {
        return $this->belongsTo(User::class, 'julgador_id');
    }

    public function isAprovado()
    {
        return $this->decisao === 'aprovado';
    }
}

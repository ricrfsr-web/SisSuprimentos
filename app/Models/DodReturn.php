<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DodReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'dod_id',
        'user_id',
        'from_role',
        'to_role',
        'observacao',
    ];

    public function dod()
    {
        return $this->belongsTo(Dod::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

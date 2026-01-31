<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'loggable_type',
        'loggable_id',
        'user_id',
        'action',
        'details',
        'properties',
        'setor',
        'log_name',
        'description',
        'causer_type',
        'causer_id',
        'subject_type',
        'subject_id',
    ];

    /**
     * Mapeamento: loggable_* → subject_*, user_id → causer_id, details → properties
     * O banco usa subject_type/subject_id, causer_type/causer_id e properties
     * Mas o código usa loggable_type/loggable_id, user_id e details
     */
    public function setAttribute($key, $value)
    {
        if ($key === 'loggable_type') {
            $key = 'subject_type';
        } elseif ($key === 'loggable_id') {
            $key = 'subject_id';
        } elseif ($key === 'user_id') {
            $key = 'causer_id';
        } elseif ($key === 'details') {
            $key = 'properties';
        }
        return parent::setAttribute($key, $value);
    }

    public function getAttribute($key)
    {
        if ($key === 'loggable_type') {
            return parent::getAttribute('subject_type');
        } elseif ($key === 'loggable_id') {
            return parent::getAttribute('subject_id');
        } elseif ($key === 'user_id') {
            return parent::getAttribute('causer_id');
        } elseif ($key === 'details') {
            return parent::getAttribute('properties');
        }
        return parent::getAttribute($key);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

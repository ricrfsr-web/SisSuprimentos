<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug'];

    /**
     * @deprecated The profile_user pivot table has been removed.
     * This relationship no longer works and should not be used.
     */
    public function users()
    {
        // Removed: return $this->belongsToMany(User::class, 'profile_user');
        // Returns empty collection for backward compatibility
        return collect();
    }
}

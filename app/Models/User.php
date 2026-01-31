<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'active',
        'lotacao',
        'cpf',
        'siape',
        'google_id',
        'google_token',
        'google_refresh_token',
        'google_token_expires_at',
    ];

    /**
     * Get the suprimentos associated with the user (if the user is 'suprido').
     */
    public function suprimentos()
    {
        return $this->hasMany(Suprimento::class);
    }

    /**
     * Get the dods associated with the user (if the user is 'demandante').
     */
    public function dods()
    {
        return $this->hasMany(Dod::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Scope para filtrar apenas usuários ativos
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function isLastAdmin(): bool
    {
        if ($this->role !== 'admin') {
            return false;
        }

        return \DB::table('users')->where('role', 'admin')->count() <= 1;
    }

    /**
     * @deprecated Profile system removed. Use role instead.
     * Returns null for backward compatibility - controllers should use role directly
     */
    public function selectedProfile()
    {
        return null;
    }

    /**
     * @deprecated Profile system removed. Use role instead.
     * Returns empty collection for backward compatibility
     */
    public function profiles()
    {
        return $this->hasMany(Profile::class, 'id', 'id')->where('id', null);
    }

    /**
     * @deprecated Profile system removed. Use role comparison instead.
     * Checks if user has a specific profile (always false now)
     */
    public function hasProfile($profileSlug)
    {
        return false;
    }
}

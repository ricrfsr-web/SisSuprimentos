<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->role === 'gestor';
    }

    public function view(User $user, User $model): bool
    {
        return $user->role === 'gestor';
    }

    public function create(User $user): bool
    {
        return $user->role === 'gestor';
    }

    public function update(User $user, User $model): bool
    {
        return $user->role === 'gestor';
    }

    public function delete(User $user, User $model): bool
    {
        if ($user->role !== 'gestor') {
            return false;
        }
        
        if ($user->id === $model->id) {
            return false;
        }

        return true;
    }

    public function restore(User $user, User $model): bool
    {
        return $user->role === 'gestor';
    }

    public function forceDelete(User $user, User $model): bool
    {
        return $user->role === 'gestor';
    }

    public function manage(User $user): bool
    {
        return $user->role === 'gestor';
    }
}

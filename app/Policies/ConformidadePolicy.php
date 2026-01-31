<?php

namespace App\Policies;

use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ConformidadePolicy
{
    use HandlesAuthorization;

    /**
     * Determina se o usuário pode acessar conformidade
     */
    public function viewAny(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
            return in_array($p, ['conformidade', 'gestor']);
    }

    /**
     * Determina se o usuário pode iniciar análise de conformidade
     */
    public function analyze(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        
        return false;
    }

    /**
     * Determina se o usuário pode fazer julgamento de conformidade
     */
    public function julgar(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        
        return false;
    }

    /**
     * Determina se o usuário pode adicionar observações
     */
    public function adicionarObservacao(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        
        // Proprietário também pode adicionar observações
        if (in_array($p, ['demandante', 'suprido']) && $suprimento->user_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determina se o usuário pode atualizar checklist
     */
    public function updateChecklist(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        
        return false;
    }

    /**
     * Determina se o usuário pode aprovar conformidade
     */
    public function aprovar(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        
        return false;
    }
}

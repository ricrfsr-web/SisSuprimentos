<?php

namespace App\Policies;

use App\Models\Dod;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DodPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        $p = $user->selectedProfile() ?? $user->role;
        return in_array($p, ['demandante','suprido','gestor','dicom','ordenador','admin']);
    }

    public function view(User $user, Dod $dod)
    {
        $p = $user->selectedProfile() ?? $user->role;
        if (in_array($p, ['gestor', 'admin'])) return true;
        if ($p === 'demandante' && $dod->user_id === $user->id) return true;
        if ($p === 'suprido' && $dod->suprimento && $dod->suprimento->user_id === $user->id) return true;
        return in_array($p, ['gestor','dicom','ordenador']);
    }

    public function analyze(User $user, Dod $dod)
    {
        $p = $user->selectedProfile() ?? $user->role;
        return in_array($p, ['gestor','dicom','admin']);
    }

    public function returnToDemandante(User $user, Dod $dod)
    {
        $p = $user->selectedProfile() ?? $user->role;
        return in_array($p, ['gestor','dicom','admin']);
    }

    public function returnToDicom(User $user, Dod $dod)
    {
        // Only the suprido linked to the dod or admin can return to dicom
        $p = $user->selectedProfile() ?? $user->role;
        if (in_array($p, ['gestor', 'admin'])) return true;
        if ($p === 'suprido' && $dod->suprimento && $dod->suprimento->user_id === $user->id) return true;
        return false;
    }

    public function edit(User $user, Dod $dod)
    {
        $p = $user->selectedProfile() ?? $user->role;
        if (in_array($p, ['gestor', 'admin'])) return true;
        if ($p === 'demandante' && $dod->user_id === $user->id && in_array($dod->status, ['rascunho', 'devolvido', 'retorno_demandante'])) return true;
        return false;
    }

    public function acceptPurchase(User $user, Dod $dod)
    {
        $p = $user->selectedProfile() ?? $user->role;
        if (in_array($p, ['gestor', 'admin'])) return true;
        if ($p === 'suprido' && $dod->suprimento && $dod->suprimento->user_id === $user->id) return true;
        return false;
    }

    public function returnToGestor(User $user, Dod $dod)
    {
        // Suprido pode devolver ao gestor após aceite/aprovação
        $p = $user->selectedProfile() ?? $user->role;
        if (in_array($p, ['gestor', 'admin'])) return true;
        if ($p === 'suprido' && $dod->suprimento && $dod->suprimento->user_id === $user->id) {
            // Pode devolver se estiver aprovado para compra ou já em execução
            return in_array($dod->status, ['aprovado_para_compra', 'comprado']);
        }
        return false;
    }

    /**
     * Determina se o usuário pode criar DOD
     */
    public function create(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
        return in_array($p, ['demandante', 'suprido', 'admin']);
    }

    /**
     * Determina se o usuário pode ordenar/aceitar compra
     */
    public function ordenarCompra(User $user, Dod $dod): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
        if ($p === 'gestor') return true;
        if ($p === 'ordenador') return true;
        return false;
    }

    /**
     * Determina se o usuário pode gerenciar orçamentos
     */
    public function manageOrcamento(User $user, Dod $dod): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
        if ($p === 'gestor' || $p === 'dicom') return true;
        if ($p === 'suprido' && $dod->suprimento && $dod->suprimento->user_id === $user->id) return true;
        return false;
    }

    /**
     * Determina se o usuário pode gerenciar compras de DOD
     */
    public function manageCompra(User $user, Dod $dod): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
        if ($p === 'admin') return true;
        if ($p === 'gestor') return true;
        return false;
    }
}

<?php

namespace App\Policies;

use App\Models\PrestacaoContas;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PrestacaoContasPolicy
{
    use HandlesAuthorization;

    /**
     * Determina se o usuário pode listar prestações
     */
    public function viewAny(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
        return in_array($p, ['demandante', 'suprido', 'conformidade', 'ordenador', 'gestor']);
    }

    /**
     * Determina se o usuário pode visualizar uma prestação específica
     */
    public function view(User $user, PrestacaoContas $prestacao): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

        if ($p === 'gestor') return true;
        
        // Proprietário do suprimento pode visualizar sua prestação
        if ($prestacao->suprimento && $prestacao->suprimento->user_id === $user->id) {
            return true;
        }

        // Conformidade e Ordenador podem visualizar
        return in_array($p, ['conformidade', 'ordenador']);
    }

    /**
     * Determina se o usuário pode criar prestação
     */
    public function create(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
        return in_array($p, ['demandante', 'suprido', 'gestor']);
    }

    /**
     * Determina se o usuário pode enviar prestação
     */
    public function enviar(User $user, PrestacaoContas $prestacao): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

        if ($p === 'gestor') return true;
        
        // Proprietário do suprimento pode enviar sua prestação
        if ($prestacao->suprimento && $prestacao->suprimento->user_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determina se o usuário pode enviar para conformidade
     */
    public function enviarParaConformidade(User $user, PrestacaoContas $prestacao): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

        if ($p === 'gestor') return true;
        
        // Proprietário pode enviar para conformidade
        if ($prestacao->suprimento && $prestacao->suprimento->user_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determina se o usuário pode reverter prestação
     */
    public function reverter(User $user, PrestacaoContas $prestacao): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

        if ($p === 'gestor') return true;
        
        // Proprietário pode reverter
        if ($prestacao->suprimento && $prestacao->suprimento->user_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Determina se o usuário pode processar conformidade
     */
    public function processarConformidade(User $user, PrestacaoContas $prestacao): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

        if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        
        return false;
    }

    /**
     * Determina se o usuário pode aprovar/rejeitar prestação (ordenador)
     */
    public function approve(User $user, PrestacaoContas $prestacao): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

        if ($p === 'gestor') return true;
        if ($p === 'ordenador') return true;
        
        return false;
    }

    /**
     * Determina se o usuário pode visualizar documentos da prestação
     */
    public function viewDocuments(User $user, PrestacaoContas $prestacao): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

        if ($p === 'gestor') return true;
        
        // Proprietário pode visualizar seus documentos
        if ($prestacao->suprimento && $prestacao->suprimento->user_id === $user->id) {
            return true;
        }

        // Conformidade, Ordenador e Dicom podem visualizar
        return in_array($p, ['conformidade', 'ordenador', 'dicom']);
    }

    /**
     * Determina se o usuário pode gerar documentos da prestação
     */
    public function generateDocuments(User $user, PrestacaoContas $prestacao): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

        if ($p === 'gestor') return true;
        
        // Proprietário pode gerar seus documentos
        if ($prestacao->suprimento && $prestacao->suprimento->user_id === $user->id) {
            return true;
        }

        // Conformidade e Dicom podem gerar
        return in_array($p, ['conformidade', 'dicom']);
    }

    /**
     * Determina se o usuário pode visualizar prestações pendentes de conformidade
     */
    public function viewPending(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

        if ($p === 'admin') return true;
        if ($p === 'conformidade') return true;
        
        return false;
    }
}

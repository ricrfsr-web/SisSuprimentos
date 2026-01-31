<?php

namespace App\Policies;

use App\Models\Suprimento;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SuprimentoPolicy
{
    use HandlesAuthorization;

    /**
     * Determina se o usuário pode listar suprimentos (em geral)
     */
    public function viewAny(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
        
        // Para área de conformidade, apenas admin e conformidade
        // Para outras áreas, diversos roles podem acessar
            return in_array($p, ['gestor', 'conformidade', 'dicom', 'ordenador']);
    }

    /**
     * Determina se pode ver próprios suprimentos
     */
    public function viewOwn(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
            return in_array($p, ['demandante', 'suprido']);
    }

    /**
     * Determina se o usuário pode visualizar um suprimento específico
     */
    public function view(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'demandante' && $suprimento->user_id === $user->id) return true;
        if ($p === 'suprido' && $suprimento->user_id === $user->id) return true;
        
        // Gestor, Dicom e Ordenador podem visualizar suprimentos em processamento
        return in_array($p, ['gestor', 'dicom', 'ordenador']);
    }

    /**
     * Determina se o usuário pode criar suprimento
     */
    public function create(User $user): bool
    {
        $p = $user->selectedProfile() ?? $user->role;
            return in_array($p, ['demandante', 'suprido']);
    }

    /**
     * Determina se o usuário pode editar um suprimento
     */
    public function edit(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        
        // Demandante/Suprido pode editar seus próprios suprimentos em status específicos
        if (in_array($p, ['demandante', 'suprido']) && $suprimento->user_id === $user->id) {
            return in_array($suprimento->status, ['novo', 'ativo']);
        }

        return false;
    }

    /**
     * Determina se o usuário pode editar dados do processo
     */
    public function editProcesso(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        
        // Gestor pode editar processo
        if ($p === 'gestor') return true;
        
        return false;
    }

    /**
     * Determina se o usuário pode editar dados da solicitação
     */
    public function editSolicitacao(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        
        // Proprietário pode editar solicitação em status específicos
        if (in_array($p, ['demandante', 'suprido']) && $suprimento->user_id === $user->id) {
            return in_array($suprimento->status, ['novo', 'ativo']);
        }

        return false;
    }

    /**
     * Determina se o usuário pode atualizar status
     */
    public function updateStatus(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'gestor') return true;
        
        return false;
    }

    /**
     * Determina se o usuário pode visualizar documentos
     */
    public function viewDocuments(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'demandante' && $suprimento->user_id === $user->id) return true;
        if ($p === 'suprido' && $suprimento->user_id === $user->id) return true;
        
        return in_array($p, ['gestor', 'dicom', 'ordenador']);
    }

    /**
     * Determina se o usuário pode gerar/baixar documentos
     */
    public function generateDocuments(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'demandante' && $suprimento->user_id === $user->id) return true;
        if ($p === 'suprido' && $suprimento->user_id === $user->id) return true;
        
        return in_array($p, ['gestor', 'dicom']);
    }

    /**
     * Determina se o usuário pode visualizar saldo
     */
    public function viewSaldo(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'demandante' && $suprimento->user_id === $user->id) return true;
        if ($p === 'suprido' && $suprimento->user_id === $user->id) return true;
        
        return in_array($p, ['gestor', 'dicom']);
    }

    /**
     * Determina se o usuário pode gerenciar conformidade
     */
    public function manageConformidade(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        if (in_array($p, ['demandante', 'suprido']) && $suprimento->user_id === $user->id) return true;
        
        return false;
    }

    /**
     * Determina se o usuário pode analisar (alias para manageConformidade)
     * Análise é restrita a admin e conformidade
     */
    public function analyze(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        
        return false;
    }

    /**
     * Determina se o usuário pode adicionar observações de conformidade
     */
    public function addConformidadeObservacao(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        if (in_array($p, ['demandante', 'suprido']) && $suprimento->user_id === $user->id) return true;
        
        return false;
    }

    /**
     * Alias para addConformidadeObservacao
     */
    public function adicionarObservacao(User $user, Suprimento $suprimento): bool
    {
        return $this->addConformidadeObservacao($user, $suprimento);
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

    /**
     * Determina se o usuário pode julgar conformidade
     */
    public function julgueConformidade(User $user, Suprimento $suprimento): bool
    {
        $p = $user->selectedProfile() ?? $user->role;

            if ($p === 'gestor') return true;
        if ($p === 'conformidade') return true;
        
        return false;
    }

    /**
     * Alias para julgueConformidade
     */
    public function julgar(User $user, Suprimento $suprimento): bool
    {
        return $this->julgueConformidade($user, $suprimento);
    }
}

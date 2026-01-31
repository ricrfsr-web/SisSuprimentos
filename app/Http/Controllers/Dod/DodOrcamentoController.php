<?php

namespace App\Http\Controllers\Dod;

use App\Http\Controllers\Controller;
use App\Models\Dod;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DodOrcamentoController extends Controller
{
    /**
     * Upload/Atualiza o orçamento PDF do DOD
     */
    public function upload(Request $request, Dod $dod)
    {
        // Apenas demandante pode alterar antes do aceite do suprido
        if ($dod->user_id !== Auth::id()) {
            return back()->withErrors('Você não tem permissão para alterar este orçamento.');
        }

        // Após aceite, não pode mais alterar o orçamento inicial
        if (in_array($dod->status, ['aprovado_ordenador', 'comprado'])) {
            return back()->withErrors('Não é possível alterar o orçamento nesta fase.');
        }

        $request->validate([
            'orcamento_pdf' => 'required|file|mimes:pdf|max:10240', // Max 10MB
        ]);

        try {
            // Remove arquivo anterior se existir
            if ($dod->orcamento_pdf && Storage::disk('public')->exists($dod->orcamento_pdf)) {
                Storage::disk('public')->delete($dod->orcamento_pdf);
            }

            $orcamentoPdfPath = $request->file('orcamento_pdf')->store('orcamentos', 'public');
            $dod->update(['orcamento_pdf' => $orcamentoPdfPath]);

            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => 'orcamento_atualizado',
                'details' => 'Orçamento PDF atualizado',
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            return back()->with('success', 'Orçamento atualizado com sucesso.');
        } catch (\Exception $e) {
            return back()->withErrors('Erro ao fazer upload: ' . $e->getMessage());
        }
    }

    /**
     * Remove o orçamento PDF do DOD
     */
    public function remove(Dod $dod)
    {
        // Apenas demandante pode remover antes do aceite
        if ($dod->user_id !== Auth::id()) {
            return back()->withErrors('Você não tem permissão para remover este orçamento.');
        }

        // Após aceite, não pode mais remover
        if (in_array($dod->status, ['aguardando_suprido', 'aprovado_ordenador', 'comprado'])) {
            return back()->withErrors('Não é possível remover o orçamento após o aceite do suprido.');
        }

        try {
            if ($dod->orcamento_pdf && Storage::disk('public')->exists($dod->orcamento_pdf)) {
                Storage::disk('public')->delete($dod->orcamento_pdf);
            }

            $dod->update(['orcamento_pdf' => null]);

            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => 'orcamento_removido',
                'details' => 'Orçamento PDF removido',
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            return back()->with('success', 'Orçamento removido com sucesso.');
        } catch (\Exception $e) {
            return back()->withErrors('Erro ao remover: ' . $e->getMessage());
        }
    }

    /**
     * Upload do orçamento corrigido (após aceite do suprido)
     */
    public function uploadCorrigido(Request $request, Dod $dod)
    {
        // Apenas demandante pode fazer upload
        if ($dod->user_id !== Auth::id()) {
            return back()->withErrors('Você não tem permissão para alterar este orçamento.');
        }

        // Só pode adicionar orçamento corrigido após aceite
        if (!in_array($dod->status, ['aguardando_suprido', 'aprovado_ordenador'])) {
            return back()->withErrors('Orçamento corrigido só pode ser enviado após aceite do suprido.');
        }

        $request->validate([
            'orcamento_corrigido_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        try {
            // Remove arquivo anterior se existir
            if ($dod->orcamento_corrigido_pdf && Storage::disk('public')->exists($dod->orcamento_corrigido_pdf)) {
                Storage::disk('public')->delete($dod->orcamento_corrigido_pdf);
            }

            $orcamentoCorrigidoPdfPath = $request->file('orcamento_corrigido_pdf')->store('orcamentos', 'public');
            $dod->update(['orcamento_corrigido_pdf' => $orcamentoCorrigidoPdfPath]);

            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => 'orcamento_corrigido_atualizado',
                'details' => 'Orçamento corrigido PDF atualizado',
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            return back()->with('success', 'Orçamento corrigido atualizado com sucesso.');
        } catch (\Exception $e) {
            return back()->withErrors('Erro ao fazer upload: ' . $e->getMessage());
        }
    }
}

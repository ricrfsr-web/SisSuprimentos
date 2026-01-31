<?php

namespace App\Http\Controllers\Suprimento;

use App\Http\Controllers\Controller;
use App\Models\Suprimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuprimentoStatusController extends Controller
{
    /**
     * Atualizar status do suprimento (simples)
     */
    public function atualizarStatus(Request $request, Suprimento $suprimento)
    {
        $user = Auth::user();

        // Apenas o dono ou gestor podem atualizar status
        if ($suprimento->user_id !== $user->id && $user->role !== 'gestor') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:novo,em_execucao,prestacao_contas,aguardando_julgamento,finalizado'
        ]);

        $statusAnterior = $suprimento->status;
        $suprimento->update(['status' => $request->status]);

        try {
            \App\Models\ActivityLog::create([
                'loggable_type' => Suprimento::class,
                'loggable_id' => $suprimento->id,
                'user_id' => $user->id,
                'action' => 'status_atualizado',
                'details' => "Status alterado de '{$statusAnterior}' para '{$request->status}'",
                'setor' => $user->lotacao ?? null,
            ]);
        } catch (\Exception $e) {}

        return back()->with('success', 'Status do suprimento atualizado com sucesso.');
    }

    /**
     * Alterar status workflow do suprimento (conformidade/ordenador)
     */
    public function alterarStatusWorkflow(Request $request, Suprimento $suprimento)
    {
        $user = Auth::user();

        // Apenas conformidade, ordenador e gestor podem alterar status manualmente
        if (!in_array($user->role, ['conformidade', 'ordenador', 'gestor'])) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:novo,em_execucao,prestacao_contas,aguardando_julgamento,finalizado'
        ]);

        $statusAnterior = $suprimento->status;
        $novoStatus = $request->status;

        $suprimento->status = $novoStatus;

        // Se mudou para prestação de contas, inicializar
        if ($novoStatus === 'prestacao_contas' && $statusAnterior !== 'prestacao_contas') {
            $suprimento->data_inicio_prestacao = now();
            if (!$suprimento->checklist) {
                \App\Models\ConformidadeChecklist::create(['suprimento_id' => $suprimento->id]);
            }
        }

        $suprimento->save();

        \App\Models\ActivityLog::create([
            'loggable_type' => \App\Models\Suprimento::class,
            'loggable_id' => $suprimento->id,
            'user_id' => $user->id,
            'action' => 'status_workflow_alterado',
            'details' => "Status alterado de '{$statusAnterior}' para '{$novoStatus}'",
            'setor' => $user->lotacao ?? null,
        ]);

        return back()->with('success', 'Status do suprimento atualizado.');
    }
}

<?php

namespace App\Http\Controllers\Suprimento;

use App\Http\Controllers\Controller;
use App\Models\Suprimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuprimentoConformidadeController extends Controller
{
    /**
     * Adicionar observação de conformidade (chat)
     */
    public function adicionarObservacao(Request $request, Suprimento $suprimento)
    {
        $user = Auth::user();

        $request->validate([
            'observacao' => 'required|string',
        ]);

        // Determinar tipo baseado no perfil
        $tipo = 'suprido';
        if ($user->role === 'conformidade') {
            $tipo = 'conformidade';
        } elseif (in_array($user->role, ['ordenador', 'gestor'])) {
            $tipo = 'sistema';
        }

        $observacao = \App\Models\ConformidadeObservacao::create([
            'suprimento_id' => $suprimento->id,
            'user_id' => $user->id,
            'observacao' => $request->observacao,
            'tipo' => $tipo,
            'visivel_suprido' => true,
        ]);

        // Se for requisição AJAX, retorna JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'observacao' => [
                    'texto' => $observacao->observacao,
                    'usuario' => $user->name,
                    'tipo' => $tipo,
                    'data' => $observacao->created_at->format('d/m/Y H:i')
                ]
            ]);
        }

        return back()->with('chat_sent', true);
    }

    /**
     * Atualizar checklist de conformidade
     */
    public function atualizarChecklist(Request $request, Suprimento $suprimento)
    {
        $user = Auth::user();

        // Apenas conformidade (ou gestor em intervenção) pode atualizar checklist
        if (!in_array($user->role, ['conformidade', 'gestor'])) {
            abort(403);
        }

        $checklist = $suprimento->checklist;
        if (!$checklist) {
            $checklist = \App\Models\ConformidadeChecklist::create(['suprimento_id' => $suprimento->id]);
        }

        $checklist->update($request->only([
            'dods_conferidos',
            'notas_fiscais_conferidas',
            'valores_conferidos',
            'prazos_conferidos',
            'documentacao_completa',
            'classificacao_correta',
            'observacoes_internas',
        ]));

        return back()->with('success', 'Checklist atualizado.');
    }

    /**
     * Marcar conformidade como aprovada (habilita julgamento)
     */
    public function aprovarConformidade(Suprimento $suprimento)
    {
        $user = Auth::user();

        // Apenas conformidade (ou gestor em intervenção) pode aprovar
        if (!in_array($user->role, ['conformidade', 'gestor'])) {
            abort(403);
        }

        $checklist = $suprimento->checklist;
        if (!$checklist || !$checklist->isCompleto()) {
            return back()->with('error', 'Checklist incompleto. Marque todos os itens antes de aprovar.');
        }

        $suprimento->marcarConformidadeAprovada($user->id);

        \App\Models\ActivityLog::create([
            'loggable_type' => \App\Models\Suprimento::class,
            'loggable_id' => $suprimento->id,
            'user_id' => $user->id,
            'action' => 'conformidade_aprovada',
            'details' => 'Conformidade aprovou o checklist. Aguardando julgamento.',
            'setor' => $user->lotacao ?? null,
        ]);

        return back()->with('success', 'Conformidade aprovada! Suprimento aguarda julgamento.');
    }

    /**
     * Julgar suprimento (aprovado ou não aprovado) - Ordenador
     */
    public function julgar(Request $request, Suprimento $suprimento)
    {
        $user = Auth::user();

        // Apenas ordenador (ou gestor em intervenção) pode julgar
        if (!in_array($user->role, ['ordenador', 'gestor'])) {
            abort(403);
        }

        // Verificar se está aguardando julgamento
        if ($suprimento->status !== 'aguardando_julgamento') {
            return back()->with('error', 'Suprimento não está aguardando julgamento.');
        }

        $request->validate([
            'decisao' => 'required|in:aprovado,nao_aprovado',
            'observacao' => 'required|string',
        ]);

        $suprimento->finalizar($user->id, $request->decisao, $request->observacao);

        \App\Models\ActivityLog::create([
            'loggable_type' => \App\Models\Suprimento::class,
            'loggable_id' => $suprimento->id,
            'user_id' => $user->id,
            'action' => 'suprimento_julgado',
            'details' => "Julgamento: {$request->decisao}",
            'setor' => $user->lotacao ?? null,
        ]);

        $mensagem = $request->decisao === 'aprovado' ? 'Suprimento aprovado!' : 'Suprimento não aprovado.';
        return back()->with('success', $mensagem);
    }
}

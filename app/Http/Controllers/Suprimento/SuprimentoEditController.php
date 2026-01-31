<?php

namespace App\Http\Controllers\Suprimento;

use App\Http\Controllers\Controller;
use App\Models\Suprimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuprimentoEditController extends Controller
{
    /**
     * Exibe formulário de edição do processo mãe
     */
    public function editProcesso(Suprimento $suprimento)
    {
        $user = Auth::user();

        // Verifica propriedade (gestor pode intervir)
        if ($suprimento->user_id !== $user->id && $user->role !== 'gestor') {
            abort(403, 'Você não tem permissão para editar este suprimento.');
        }

        return view('suprimentos.edit_processo', compact('suprimento'));
    }

    /**
     * Atualiza o processo_mae e períodos
     */
    public function updateProcesso(Request $request, Suprimento $suprimento)
    {
        $user = Auth::user();

        if ($suprimento->user_id !== $user->id && $user->role !== 'gestor') {
            abort(403);
        }

        $request->validate([
            'processo_mae' => 'required|string|max:255',
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio',
            'prazo_prestacao' => 'required|date',
        ]);

        $before = "Processo: {$suprimento->processo_mae}, Período: {$suprimento->data_inicio} - {$suprimento->data_fim}, Prestação: {$suprimento->prazo_prestacao}";
        
        $suprimento->update([
            'processo_mae' => $request->processo_mae,
            'data_inicio' => $request->data_inicio,
            'data_fim' => $request->data_fim,
            'prazo_prestacao' => $request->prazo_prestacao,
        ]);

        // Se já existe saldo e ainda estava em "novo", promove para execução
        if ($suprimento->status === 'novo' && $suprimento->saldos()->exists()) {
            $suprimento->status = 'em_execucao';
            $suprimento->save();
        }

        $after = "Processo: {$request->processo_mae}, Período: {$request->data_inicio} - {$request->data_fim}, Prestação: {$request->prazo_prestacao}";

        \App\Models\ActivityLog::create([
            'loggable_type' => Suprimento::class,
            'loggable_id' => $suprimento->id,
            'user_id' => $user->id,
            'action' => 'processo_atualizado',
            'details' => "Dados atualizados. Antes: {$before}. Depois: {$after}",
            'setor' => $user->lotacao ?? null,
        ]);

        return redirect()->route('suprimentos.index')->with('success', 'Dados do suprimento atualizados.');
    }

    /**
     * Exibe formulário de edição da solicitação
     */
    public function editSolicitacao(Suprimento $suprimento)
    {
        $suprimento->load('saldos');
        
        // Apenas o suprido dono ou gestor pode editar, e somente enquanto status é "novo"
        if (($suprimento->user_id !== Auth::id() && Auth::user()->role !== 'gestor') || $suprimento->status !== 'novo') {
            abort(403);
        }

        return view('suprimentos.edit-solicitacao', compact('suprimento'));
    }

    /**
     * Atualizar solicitação e incrementar versão
     */
    public function updateSolicitacao(Request $request, Suprimento $suprimento)
    {
        // Apenas o suprido dono ou gestor pode editar, e somente enquanto status é "novo"
        if (($suprimento->user_id !== Auth::id() && Auth::user()->role !== 'gestor') || $suprimento->status !== 'novo') {
            abort(403);
        }

        $request->validate([
            'proponente_nome' => 'required|string|max:255',
            'proponente_cpf' => 'required|string|max:14',
            'proponente_siape' => 'nullable|string|max:20',
            'proponente_cargo' => 'required|string|max:255',
            'proponente_setor' => 'required|string|max:255',
            'proponente_ramal' => 'nullable|string|max:20',
            'suprido_nome' => 'required|string|max:255',
            'suprido_cpf' => 'required|string|max:14',
            'suprido_siape' => 'nullable|string|max:20',
            'suprido_cargo' => 'required|string|max:255',
            'suprido_setor' => 'required|string|max:255',
            'suprido_ramal' => 'nullable|string|max:20',
            'naturezas' => 'required|array',
            'naturezas.*' => 'nullable|numeric|min:0',
            'prazo_dias' => 'required|integer|min:1',
            'justificativa_prazo' => 'nullable|string',
        ]);

        $naturezasInput = $request->input('naturezas', []);
        $solicitacaoNaturezas = [];
        $valorTotal = 0;

        foreach ($naturezasInput as $codigo => $valor) {
            $valorNumerico = (float) ($valor ?? 0);
            if ($valorNumerico > 0) {
                $solicitacaoNaturezas[] = [
                    'codigo' => $codigo,
                    'valor' => $valorNumerico,
                ];
                $valorTotal += $valorNumerico;
            }
        }

        if ($valorTotal <= 0) {
            return back()->withErrors('Informe ao menos um valor para natureza de despesa.')->withInput();
        }

        $suprimento->update($request->only([
            'proponente_nome', 'proponente_cpf', 'proponente_siape', 'proponente_cargo', 
            'proponente_setor', 'proponente_ramal', 'suprido_nome', 'suprido_cpf', 
            'suprido_siape', 'suprido_cargo', 'suprido_setor', 'suprido_ramal', 
            'prazo_dias', 'justificativa_prazo'
        ]) + [
            'valor_total' => $valorTotal,
            'solicitacao_naturezas' => $solicitacaoNaturezas,
        ]);

        // Atualizar valores dos saldos
        foreach ($suprimento->saldos as $saldo) {
            $fieldName = 'valor_' . $saldo->natureza_despesa;
            if ($request->has($fieldName)) {
                $saldo->valor_total = $request->input($fieldName);
                $saldo->save();
            }
        }

        // Incrementar versão
        $suprimento->increment('versao_solicitacao');

        // Registrar log
        \App\Models\ActivityLog::create([
            'loggable_type' => Suprimento::class,
            'loggable_id' => $suprimento->id,
            'user_id' => Auth::id(),
            'action' => 'solicitacao_editada',
            'details' => "Solicitação corrigida - versão {$suprimento->versao_solicitacao}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('suprimentos.index')->with('success', 'Solicitação atualizada com sucesso! Nova versão: ' . $suprimento->versao_solicitacao);
    }
}

<?php

namespace App\Http\Controllers\Suprimento;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Suprimento;
use App\Models\Saldo;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class SuprimentoSaldoController extends Controller
{
    // Mostrar a tela de saldos do suprimento e formulário para inserir
    public function index(Suprimento $suprimento)
    {
        $suprimento->load('saldos');
        $selected = Auth::user()->role;
        // Apenas o dono do suprimento (suprido) ou gestor pode gerir
        if (Auth::id() !== $suprimento->user_id && $selected !== 'gestor') {
            abort(403);
        }

        // Busca classificações ativas do banco de dados
        $naturezas = \App\Models\ClassificacaoOrcamentaria::where('ativo', true)
            ->orderBy('elemento')
            ->orderBy('codigo')
            ->get();

        return view('suprimentos.saldos', compact('suprimento', 'naturezas'));
    }

    // Armazenar saldo manualmente
    public function store(Request $request, Suprimento $suprimento)
    {
        $selected = Auth::user()->role;
        if (Auth::id() !== $suprimento->user_id && $selected !== 'gestor') {
            abort(403);
        }

        $request->validate([
            'natureza_despesa' => 'required|string|max:32',
            'valor_total' => 'required|numeric|min:0.01',
            'numero_empenho' => 'required|string|regex:/^[0-9]+$/',
            'data_emissao' => 'required|date',
        ]);

        // Normaliza natureza removendo qualquer caracter não numérico (aceita 3.3.90.30 ou 339030)
        $natureza = preg_replace('/\D/', '', $request->input('natureza_despesa'));

        // Valida formato (mínimo 6 dígitos para elemento)
        if (strlen($natureza) < 6) {
            return back()->withErrors('Código de natureza inválido. Use pelo menos 6 dígitos (elemento).')->withInput();
        }
        
        // Extrai elemento (6 primeiros dígitos) para armazenamento
        $elemento = substr($natureza, 0, 6);
        
        // Verifica se a classificação existe e está ativa
        $naturezaExiste = \App\Models\ClassificacaoOrcamentaria::where('elemento', $elemento)
            ->where('ativo', true)
            ->exists();
        
        if (!$naturezaExiste) {
            return back()->withErrors('Classificação de despesa não cadastrada ou inativa. Elemento: ' . $elemento)->withInput();
        }

        // Cria novo saldo (não mais soma, cria registro separado para cada empenho)
        $saldo = Saldo::create([
            'suprimento_id' => $suprimento->id,
            'natureza_despesa' => $elemento,
            'valor_total' => (float) $request->valor_total,
            'valor_bloqueado' => 0,
            'valor_executado' => 0,
            'numero_empenho' => $request->numero_empenho,
            'data_emissao' => $request->data_emissao,
        ]);

        // Se já possui dados do processo e estava em "novo", passa para execução
        if (
            $suprimento->status === 'novo'
            && $suprimento->processo_mae
            && $suprimento->data_inicio
            && $suprimento->data_fim
            && $suprimento->prazo_prestacao
        ) {
            $suprimento->status = 'em_execucao';
            $suprimento->save();
        }

        // Registra log de atividade
        ActivityLog::create([
            'loggable_type' => \App\Models\Saldo::class,
            'loggable_id' => $saldo->id,
            'user_id' => Auth::id(),
            'action' => 'saldo_adicionado',
            'details' => "Natureza: {$elemento}; Valor: {$request->valor_total}; Empenho: {$request->numero_empenho}; Data Emissão: {$request->data_emissao}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('suprimentos.saldos', $suprimento)->with('success', 'Saldo adicionado com sucesso.');
    }

    // (Opcional) remover saldo - reduz valor_total
    public function destroy(Request $request, Suprimento $suprimento, $saldoId)
    {
        $selected = Auth::user()->role;
        if (Auth::id() !== $suprimento->user_id && $selected !== 'gestor') {
            abort(403);
        }

        $saldo = Saldo::where('suprimento_id', $suprimento->id)->where('id', $saldoId)->firstOrFail();

        // Simplesmente deletar se não houver bloqueado/executado
        if (($saldo->valor_bloqueado ?? 0) > 0 || ($saldo->valor_executado ?? 0) > 0) {
            return back()->withErrors('Não é possível apagar saldo que possui valores bloqueados ou executados. Reduza manualmente antes.');
        }

        $saldo->delete();

        ActivityLog::create([
            'loggable_type' => \App\Models\Saldo::class,
            'loggable_id' => $saldoId,
            'user_id' => Auth::id(),
            'action' => 'saldo_removido',
            'details' => "Saldo ID removido: {$saldoId}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('suprimentos.saldos', $suprimento)->with('success', 'Saldo removido');
    }

    // Atualizar saldo existente
    public function update(Request $request, Suprimento $suprimento, $saldoId)
    {
        $selected = Auth::user()->role;
        if (Auth::id() !== $suprimento->user_id && $selected !== 'gestor') {
            abort(403);
        }

        $saldo = Saldo::where('suprimento_id', $suprimento->id)->where('id', $saldoId)->firstOrFail();

        $request->validate([
            'natureza_despesa' => 'required|string|max:32',
            'valor_total' => 'required|numeric|min:0.01',
            'numero_empenho' => 'required|string|regex:/^[0-9]+$/',
            'data_emissao' => 'required|date',
        ]);

        // Normaliza natureza
        $natureza = preg_replace('/\D/', '', $request->input('natureza_despesa'));

        if (strlen($natureza) < 6) {
            return back()->withErrors('Código de natureza inválido. Use pelo menos 6 dígitos.')->withInput();
        }
        
        // Extrai elemento
        $elemento = substr($natureza, 0, 6);
        
        // Verifica se existe e está ativa
        $naturezaExiste = \App\Models\ClassificacaoOrcamentaria::where('elemento', $elemento)
            ->where('ativo', true)
            ->exists();
        
        if (!$naturezaExiste) {
            return back()->withErrors('Classificação de despesa não cadastrada ou inativa.')->withInput();
        }

        $before = "Natureza: {$saldo->natureza_despesa}, Valor: {$saldo->valor_total}, Empenho: {$saldo->numero_empenho}, Emissão: {$saldo->data_emissao}";

        $saldo->update([
            'natureza_despesa' => $elemento,
            'valor_total' => (float) $request->valor_total,
            'numero_empenho' => $request->numero_empenho,
            'data_emissao' => $request->data_emissao,
        ]);

        $after = "Natureza: {$elemento}, Valor: {$request->valor_total}, Empenho: {$request->numero_empenho}, Emissão: {$request->data_emissao}";

        ActivityLog::create([
            'loggable_type' => \App\Models\Saldo::class,
            'loggable_id' => $saldo->id,
            'user_id' => Auth::id(),
            'action' => 'saldo_atualizado',
            'details' => "Antes: {$before}. Depois: {$after}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('suprimentos.saldos', $suprimento)->with('success', 'Saldo atualizado com sucesso.');
    }
}

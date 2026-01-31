<?php

namespace App\Http\Controllers\Suprimento;

use App\Http\Controllers\Controller;
use App\Models\Suprimento;
use App\Models\ClassificacaoOrcamentaria;
use Illuminate\Support\Facades\Auth;

class SuprimentoDocumentController extends Controller
{
    /**
     * Gerar PDF da Solicitação de Concessão
     */
    public function gerarPdfSolicitacao(Suprimento $suprimento)
    {
        $suprimento->load(['user', 'saldos']);

        // Mapeia descrições das naturezas solicitadas para exibir no PDF sem consultar tabela removida
        $solicitacaoNaturezas = collect($suprimento->solicitacao_naturezas ?? []);
        $elementos = $solicitacaoNaturezas
            ->map(fn ($n) => ClassificacaoOrcamentaria::extrairElemento($n['codigo'] ?? ''))
            ->filter();

        if ($elementos->isEmpty() && $suprimento->saldos) {
            $elementos = $suprimento->saldos->pluck('natureza_despesa')->filter();
        }

        $classificacoesMap = ClassificacaoOrcamentaria::whereIn('elemento', $elementos->unique()->values())
            ->get()
            ->keyBy('elemento');
        
        $user = Auth::user();
        // Dono ou perfis autorizados (gestor pode assumir funções de outros)
        if ($suprimento->user_id !== $user->id && !in_array($user->role, ['gestor', 'ordenador'])) {
            abort(403);
        }

        $pdf = \PDF::loadView('suprimentos.pdf-solicitacao', compact('suprimento', 'classificacoesMap'));
        $pdf->setPaper('A4', 'portrait');
        
        $versao = $suprimento->versao_solicitacao ?? 1;
        $filename = "Solicitacao_Suprimento_{$suprimento->id}_v{$versao}.pdf";
        
        return $pdf->download($filename);
    }

    /**
     * Gerar PDF de execução do suprimento
     */
    public function gerarPdfExecucao(Suprimento $suprimento)
    {
        $suprimento->load(['dods.items.compras', 'user', 'saldos']);
        
        $user = Auth::user();
        // Acesso: dono, gestor, conformidade, ordenador
        if ($suprimento->user_id !== $user->id && !in_array($user->role, ['gestor', 'conformidade', 'ordenador'])) {
            abort(403);
        }

        // Mapa de classificações por elemento para uso nos PDFs (evita tabela removida naturezas_despesa)
        $elementos = collect($suprimento->saldos)->pluck('natureza_despesa')->filter();
        $classificacoesMap = ClassificacaoOrcamentaria::whereIn('elemento', $elementos->unique()->values())
            ->get()
            ->keyBy('elemento');

        // Buscar logs
        $suprimentoLogs = \App\Models\ActivityLog::where('loggable_type', \App\Models\Suprimento::class)
                            ->where('loggable_id', $suprimento->id)
                            ->orderBy('created_at', 'asc')
                            ->get();
        
        $dodIds = $suprimento->dods->pluck('id')->toArray();
        $dodLogs = \App\Models\ActivityLog::where('loggable_type', \App\Models\Dod::class)
                            ->whereIn('loggable_id', $dodIds)
                            ->orderBy('created_at', 'asc')
                            ->get()
                            ->groupBy('loggable_id');
        
        $dodReturns = \App\Models\DodReturn::with('user')
                    ->whereIn('dod_id', $dodIds)
                    ->orderBy('created_at','asc')
                    ->get()
                    ->groupBy('dod_id');
        
        $compraIds = [];
        foreach($suprimento->dods as $d) {
            foreach($d->items as $it) {
                $compraIds = array_merge($compraIds, $it->compras->pluck('id')->toArray());
            }
        }
        
        $compraLogs = collect();
        if (!empty($compraIds)) {
            $compraLogs = \App\Models\ActivityLog::where('loggable_type', \App\Models\Compra::class)
                            ->whereIn('loggable_id', $compraIds)
                            ->orderBy('created_at','asc')
                            ->get()
                            ->groupBy('loggable_id');
        }

        $pdf = \PDF::loadView('pdf.prestacao_contas', compact('suprimento', 'user', 'suprimentoLogs', 'dodLogs', 'compraLogs', 'dodReturns', 'classificacoesMap'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->stream('execucao_suprimento_'.$suprimento->id.'.pdf');
    }

    /**
     * Exibir planilha de execução do suprimento
     */
    public function planilha($id)
    {
        $suprimento = Suprimento::with(['dods.items.compras', 'user', 'saldos'])->findOrFail($id);
        
        $user = Auth::user();
        // Acesso: dono, gestor, conformidade, ordenador
        if ($suprimento->user_id !== $user->id && !in_array($user->role, ['gestor', 'conformidade', 'ordenador'])) {
            abort(403);
        }

        // Buscar logs
        $suprimentoLogs = \App\Models\ActivityLog::where('loggable_type', \App\Models\Suprimento::class)
                            ->where('loggable_id', $suprimento->id)
                            ->orderBy('created_at', 'asc')
                            ->get();
        
        $dodIds = $suprimento->dods->pluck('id')->toArray();
        $dodLogs = \App\Models\ActivityLog::where('loggable_type', \App\Models\Dod::class)
                            ->whereIn('loggable_id', $dodIds)
                            ->orderBy('created_at', 'asc')
                            ->get()
                            ->groupBy('loggable_id');
        
        $dodReturns = \App\Models\DodReturn::with('user')
                    ->whereIn('dod_id', $dodIds)
                    ->orderBy('created_at','asc')
                    ->get()
                    ->groupBy('dod_id');
        
        $compraIds = [];
        foreach($suprimento->dods as $d) {
            foreach($d->items as $it) {
                $compraIds = array_merge($compraIds, $it->compras->pluck('id')->toArray());
            }
        }
        
        $compraLogs = collect();
        if (!empty($compraIds)) {
            $compraLogs = \App\Models\ActivityLog::where('loggable_type', \App\Models\Compra::class)
                            ->whereIn('loggable_id', $compraIds)
                            ->orderBy('created_at','asc')
                            ->get()
                            ->groupBy('loggable_id');
        }

        return view('suprimentos.planilha', compact('suprimento', 'suprimentoLogs', 'dodLogs', 'compraLogs', 'dodReturns'));
    }
}

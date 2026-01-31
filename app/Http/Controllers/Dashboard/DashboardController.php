<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Suprimento;
use App\Models\Dod;
use App\Models\Saldo;
use App\Models\Compra;
use App\Models\User;
use App\Models\PrestacaoContas;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $selected = Auth::user()->role;
        
        // Apenas gestor pode acessar
        if (!in_array($selected, ['gestor'])) {
            abort(403, 'Acesso restrito a gestores');
        }

        // 1. SUPRIMENTOS - Estatísticas gerais
        $totalSuprimentos = Suprimento::count();
        $suprimentosAtivos = Suprimento::where('status', 'ativo')->count();
        $suprimentosFinalizados = Suprimento::where('status', 'finalizado')->count();
        $suprimentosPendentes = Suprimento::where('status', 'pendente')->count();

        // 2. PEDIDOS (DODs) - Estatísticas
        $totalDods = Dod::count();
        $dodsEmAnalise = Dod::where('status', 'em_analise')->count();
        $dodsAguardandoSuprido = Dod::where('status', 'aguardando_suprido')->count();
        $dodsAprovados = Dod::where('status', 'aprovado_ordenador')->count();
        $dodsComprados = Dod::where('status', 'comprado')->count();

        // 3. SALDOS - Totais gerais
        $saldoTotal = Saldo::sum('valor_total');
        $saldoBloqueado = Saldo::sum('valor_bloqueado');
        $saldoExecutado = Saldo::sum('valor_executado');
        $saldoDisponivel = $saldoTotal - $saldoBloqueado - $saldoExecutado;

        // 4. GASTOS POR UNIDADE (Suprido)
        $gastosPorUnidade = Suprimento::with('user')
            ->join('saldos', 'suprimentos.id', '=', 'saldos.suprimento_id')
            ->select(
                'suprimentos.user_id',
                DB::raw('SUM(saldos.valor_executado) as total_executado'),
                DB::raw('SUM(saldos.valor_bloqueado) as total_bloqueado'),
                DB::raw('SUM(saldos.valor_total) as total_limite')
            )
            ->groupBy('suprimentos.user_id')
            ->get()
            ->map(function($item) {
                $user = User::find($item->user_id);
                return [
                    'usuario' => $user ? $user->name : 'N/A',
                    'lotacao' => $user ? $user->lotacao : 'N/A',
                    'total_limite' => $item->total_limite,
                    'total_executado' => $item->total_executado,
                    'total_bloqueado' => $item->total_bloqueado,
                    'disponivel' => $item->total_limite - $item->total_executado - $item->total_bloqueado,
                ];
            });

        // 5. GASTOS POR ELEMENTO DE DESPESA
        $gastosPorElemento = Saldo::select(
                'natureza_despesa',
                DB::raw('SUM(valor_total) as total_limite'),
                DB::raw('SUM(valor_executado) as total_executado'),
                DB::raw('SUM(valor_bloqueado) as total_bloqueado')
            )
            ->groupBy('natureza_despesa')
            ->orderBy('total_executado', 'desc')
            ->get()
            ->map(function($item) {
                return [
                    'natureza' => $item->natureza_despesa,
                    'total_limite' => $item->total_limite,
                    'total_executado' => $item->total_executado,
                    'total_bloqueado' => $item->total_bloqueado,
                    'disponivel' => $item->total_limite - $item->total_executado - $item->total_bloqueado,
                    'percentual' => $item->total_limite > 0 ? ($item->total_executado / $item->total_limite) * 100 : 0,
                ];
            });

        // 6. COMPRAS RECENTES
        $comprasRecentes = Compra::with(['dodItem.dod.user', 'dodItem.dod.suprimento.user'])
            ->orderBy('data_compra', 'desc')
            ->limit(10)
            ->get();

        // 7. SUPRIMENTOS COM DETALHES
        $suprimentosDetalhados = Suprimento::with(['user', 'saldos'])
            ->orderBy('data_fim', 'desc')
            ->get()
            ->map(function($sup) {
                $totalLimite = $sup->saldos->sum('valor_total');
                $totalExecutado = $sup->saldos->sum('valor_executado');
                $totalBloqueado = $sup->saldos->sum('valor_bloqueado');
                
                // Agrupa saldos por natureza de despesa
                $saldosPorNatureza = $sup->saldos->map(function($saldo) {
                    return [
                        'natureza' => $saldo->natureza_despesa,
                        'limite' => $saldo->valor_total,
                        'executado' => $saldo->valor_executado,
                        'bloqueado' => $saldo->valor_bloqueado,
                        'disponivel' => $saldo->valor_total - $saldo->valor_executado - $saldo->valor_bloqueado,
                    ];
                });
                
                return [
                    'id' => $sup->id,
                    'suprido' => $sup->user->name ?? 'N/A',
                    'lotacao' => $sup->user->lotacao ?? 'N/A',
                    'processo' => $sup->processo_mae,
                    'data_inicio' => $sup->data_inicio,
                    'data_fim' => $sup->data_fim,
                    'status' => $sup->status,
                    'total_limite' => $totalLimite,
                    'total_executado' => $totalExecutado,
                    'total_bloqueado' => $totalBloqueado,
                    'disponivel' => $totalLimite - $totalExecutado - $totalBloqueado,
                    'percentual_executado' => $totalLimite > 0 ? ($totalExecutado / $totalLimite) * 100 : 0,
                    'saldos_por_natureza' => $saldosPorNatureza,
                ];
            });

        // 8. TIMELINE - Atividades recentes
        $timeline = collect();
        
        // DODs criados nos últimos 30 dias
        $dodsRecentes = Dod::with('user')
            ->where('created_at', '>=', now()->subDays(30))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        foreach ($dodsRecentes as $dod) {
            $timeline->push([
                'tipo' => 'dod',
                'data' => $dod->created_at,
                'titulo' => "DOD #{$dod->id} criado",
                'descricao' => "Por: {$dod->user->name}",
                'status' => $dod->status,
            ]);
        }

        // Prestações recentes
        $prestacoesRecentes = PrestacaoContas::with('suprimento.user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        foreach ($prestacoesRecentes as $prest) {
            $timeline->push([
                'tipo' => 'prestacao',
                'data' => $prest->created_at,
                'titulo' => "Prestação #{$prest->id}",
                'descricao' => "Suprido: " . ($prest->suprimento->user->name ?? 'N/A'),
                'status' => $prest->status,
            ]);
        }

        $timeline = $timeline->sortByDesc('data')->take(15)->values();

        // 9. MÉTRICAS DE PRAZO
        $suprimentosVencendo = Suprimento::where('status', 'ativo')
            ->where('data_fim', '<=', now()->addDays(30))
            ->count();

        $dodsAguardandoTempo = Dod::where('status', 'em_analise')
            ->where('created_at', '<=', now()->subDays(5))
            ->count();

        // 10. ÚLTIMOS SUPRIMENTOS (para corrigir erro na view)
        $ultimosSuprimentos = Suprimento::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 11. ÚLTIMOS DODS (para corrigir erro na view)
        $ultimosDods = Dod::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.gestor', compact(
            'totalSuprimentos',
            'suprimentosAtivos',
            'suprimentosFinalizados',
            'suprimentosPendentes',
            'totalDods',
            'dodsEmAnalise',
            'dodsAguardandoSuprido',
            'dodsAprovados',
            'dodsComprados',
            'saldoTotal',
            'saldoBloqueado',
            'saldoExecutado',
            'saldoDisponivel',
            'gastosPorUnidade',
            'gastosPorElemento',
            'comprasRecentes',
            'suprimentosDetalhados',
            'timeline',
            'suprimentosVencendo',
            'dodsAguardandoTempo',
            'ultimosSuprimentos',
            'ultimosDods'
        ));
    }

    // Dashboard público (embed)
    public function publicView()
    {
        // Mesma lógica mas sem autenticação
        $totalSuprimentos = Suprimento::count();
        $suprimentosAtivos = Suprimento::where('status', 'ativo')->count();
        $totalDods = Dod::count();
        $dodsComprados = Dod::where('status', 'comprado')->count();
        
        $saldoTotal = Saldo::sum('valor_total');
        $saldoExecutado = Saldo::sum('valor_executado');
        $saldoDisponivel = $saldoTotal - Saldo::sum('valor_bloqueado') - $saldoExecutado;

        $gastosPorElemento = Saldo::select(
                'natureza_despesa',
                DB::raw('SUM(valor_total) as total_limite'),
                DB::raw('SUM(valor_executado) as total_executado')
            )
            ->groupBy('natureza_despesa')
            ->orderBy('total_executado', 'desc')
            ->get();

        return view('dashboard.public', compact(
            'totalSuprimentos',
            'suprimentosAtivos',
            'totalDods',
            'dodsComprados',
            'saldoTotal',
            'saldoExecutado',
            'saldoDisponivel',
            'gastosPorElemento'
        ));
    }
}

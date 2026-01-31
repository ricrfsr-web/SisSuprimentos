<?php

namespace App\Http\Controllers\Suprimento;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Suprimento;
use Illuminate\Support\Facades\Auth;

/**
 * Controller principal de Suprimentos - Operações CRUD básicas
 * 
 * Responsabilidades:
 * - Listar suprimentos (index)
 * - Visualizar detalhes de um suprimento (show)
 * - Criar novo suprimento (store)
 * 
 * Controladores especializados:
 * - SuprimentoEditController: Edição de processo e solicitação
 * - SuprimentoDocumentController: Geração de PDFs e planilhas
 * - SuprimentoStatusController: Atualização de status
 * - SuprimentoConformidadeController: Conformidade, checklist e julgamento
 */
class SuprimentoController extends Controller
{
    /**
     * Lista todos os suprimentos do usuário (Gestão de Carteira)
     */
    public function index()
    {
        $user = Auth::user();

        $classificacoes = \App\Models\ClassificacaoOrcamentaria::where('ativo', true)
            ->orderBy('elemento')
            ->orderBy('codigo')
            ->get();

        $classificacoesJson = $classificacoes->map(function ($c) {
            return [
                'codigo' => $c->codigo,
                'descricao' => $c->descricao,
                'codigo_formatado' => \App\Models\ClassificacaoOrcamentaria::formatarCodigo($c->codigo),
            ];
        })->values()->toArray();

        // Perfis de análise veem todos os suprimentos (gestor pode intervir)
        if (in_array($user->role, ['conformidade', 'ordenador', 'gestor'])) {
            $suprimentos = Suprimento::with(['checklist', 'julgamento'])->orderByDesc('id')->get();
        } else {
            $suprimentos = Suprimento::with(['checklist', 'julgamento'])->where('user_id', $user->id)->orderByDesc('id')->get();
        }

        // Atualiza automaticamente status para prestacao_contas quando aplicável
        foreach ($suprimentos as $s) {
            // Se data_fim passou e ainda está em execução, inicia prestação
            if ($s->status === 'em_execucao' && $s->data_fim && $s->data_fim < now()->toDateString()) {
                $s->iniciarPrestacaoContas();
            }
        }

        return view('suprimentos.index', compact('suprimentos', 'classificacoes', 'classificacoesJson'));
    }

    /**
     * Exibir formulário de criação de novo suprimento
     */
    public function createSuprimento()
    {
        $classificacoes = \App\Models\ClassificacaoOrcamentaria::where('ativo', true)
            ->orderBy('elemento')
            ->orderBy('codigo')
            ->get();

        $classificacoesJson = $classificacoes->map(function ($c) {
            return [
                'codigo' => $c->codigo,
                'descricao' => $c->descricao,
                'codigo_formatado' => \App\Models\ClassificacaoOrcamentaria::formatarCodigo($c->codigo),
            ];
        })->values()->toArray();

        return view('suprimentos.create', compact('classificacoes', 'classificacoesJson'));
    }

    /**
     * Exibe detalhes completos de um suprimento
     */
    public function show(Suprimento $suprimento)
    {
        $suprimento->load(['dods.items.compras', 'user', 'saldos', 'observacoesConformidade.user', 'checklist', 'julgamento.julgador']);
        
        $user = Auth::user();
        // Todos os usuários autenticados podem visualizar suprimentos
        // Mas apenas alguns podem editar
        $podeEditar = $suprimento->user_id === $user->id || in_array($user->role, ['conformidade', 'ordenador', 'gestor']);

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

        // Obter perfil atual
        $current_profile = $user->role;

        return view('suprimentos.show', compact('suprimento', 'suprimentoLogs', 'dodLogs', 'compraLogs', 'dodReturns', 'current_profile', 'podeEditar'));
    }

    /**
     * Solicitar novo suprimento (criação de rascunho)
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'proponente_nome' => 'required|string|max:255',
            'proponente_cpf' => 'nullable|string|max:14',
            'proponente_siape' => 'nullable|string|max:20',
            'proponente_cargo' => 'required|string|max:255',
            'proponente_setor' => 'nullable|string|max:255',
            'proponente_ramal' => 'nullable|string|max:50',
            'suprido_nome' => 'required|string|max:255',
            'suprido_cpf' => 'nullable|string|max:14',
            'suprido_siape' => 'nullable|string|max:20',
            'suprido_cargo' => 'required|string|max:255',
            'suprido_setor' => 'nullable|string|max:255',
            'suprido_ramal' => 'nullable|string|max:50',
            'naturezas' => 'required|array',
            'naturezas.*' => 'nullable|numeric|min:0',
            'prazo_dias' => 'required|in:60,90',
            'justificativa_prazo' => 'required_if:prazo_dias,90|nullable|string|max:1000',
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

        $suprimento = Suprimento::create([
            'user_id' => $user->id,
            'proponente_nome' => $request->proponente_nome,
            'proponente_cpf' => $request->proponente_cpf,
            'proponente_siape' => $request->proponente_siape,
            'proponente_cargo' => $request->proponente_cargo,
            'proponente_setor' => $request->proponente_setor,
            'proponente_ramal' => $request->proponente_ramal,
            'suprido_nome' => $request->suprido_nome,
            'suprido_cpf' => $request->suprido_cpf,
            'suprido_siape' => $request->suprido_siape,
            'suprido_cargo' => $request->suprido_cargo,
            'suprido_setor' => $request->suprido_setor,
            'suprido_ramal' => $request->suprido_ramal,
            'processo_mae' => null,
            'valor_total' => $valorTotal,
            'solicitacao_naturezas' => $solicitacaoNaturezas,
            'data_inicio' => null,
            'data_fim' => null,
            'prazo_prestacao' => null,
            'prazo_dias' => $request->prazo_dias,
            'justificativa_prazo' => $request->justificativa_prazo,
            'status' => 'novo'
        ]);

        // Registra ActivityLog da solicitação
        $naturezasResumo = collect($solicitacaoNaturezas)->map(fn($n) => "{$n['codigo']}: R$ " . number_format($n['valor'], 2, ',', '.'))->join(', ');
        $detalhe = "Solicitação criada. Proponente: {$request->proponente_nome}, Suprido: {$request->suprido_nome}, Valor Total: R$ " . number_format($valorTotal, 2, ',', '.') . ", Naturezas: {$naturezasResumo}, Prazo: {$request->prazo_dias} dias";
        if ($request->prazo_dias == 90 && $request->justificativa_prazo) {
            $detalhe .= ", Justificativa: " . substr($request->justificativa_prazo, 0, 100);
        }

        try {
            \App\Models\ActivityLog::create([
                'loggable_type' => Suprimento::class,
                'loggable_id' => $suprimento->id,
                'user_id' => $user->id,
                'action' => 'suprimento_solicitado',
                'details' => $detalhe,
                'setor' => $user->lotacao ?? null,
            ]);
        } catch (\Exception $e) {
            // não bloqueia o fluxo
        }

        return redirect()->route('suprimentos.index')->with('success', 'Solicitação de suprimento criada com sucesso.');
    }
}

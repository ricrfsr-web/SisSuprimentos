<?php

namespace App\Http\Controllers\Dod;

use App\Http\Controllers\Controller;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\User; // Para listar supridos no form
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DodReturn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\ActivityLog;

class DodController extends Controller
{
    // ...existing code...
    /**
     * Lista os DODs
     */
    public function index()
    {
        $user = Auth::user();
        $selected = $user->selectedProfile() ?? $user->role;
        
        // RECUPERA RASCUNHOS INDEPENDENTEMENTE DO PERFIL
        // Todo usuário deve ver seus próprios rascunhos no topo
        $rascunhos = Dod::where('user_id', $user->id)
                        ->where('status', 'rascunho')
                        ->orderBy('updated_at', 'desc')
                        ->get();

        $query = Dod::with(['user', 'items', 'suprimento.user']);

        // Se for Demandante, vê APENAS os seus pedidos
        if ($selected === 'demandante') {
            $query->where('user_id', $user->id);
            $dods = $query->where('status', '!=', 'rascunho')
                        ->orderBy('ano', 'desc')
                        ->orderBy('numero_sequencial', 'desc')
                        ->get();
        }
        // Se for Suprido, vê apenas DODs vinculados aos seus suprimentos
        elseif ($selected === 'suprido') {
            $suprimentoIds = \App\Models\Suprimento::where('user_id', $user->id)->pluck('id')->toArray();
            $query->whereIn('suprimento_id', $suprimentoIds);
            
            $dods = $query->where('status', '!=', 'rascunho')
                        ->orderBy('ano', 'desc')
                        ->orderBy('numero_sequencial', 'desc')
                        ->get();
            // Suprido não vê rascunho de outros, mas vê os seus próprios (já carregados acima)
        }
        // Demais perfis (gestor, ordenador, conformidade, dicom) vêem todos (exceto rascunhos)
        else {
            $dods = $query->where('status', '!=', 'rascunho')
                        ->orderBy('ano', 'desc')
                        ->orderBy('numero_sequencial', 'desc')
                        ->get();
        }
        
        return view('dods.index', compact('dods', 'rascunhos'));
    }

    /**
     * Mostra o formulário de criação de nova demanda
     * Se passar ?id=X, carrega o rascunho
     */
    public function createDod(Request $request)
    {
        // Busca usuários que podem ser supridos (para popular o select)
        $supridos = User::where('role', 'suprido')->get(); 

        $draft = null;
        if ($request->has('id')) {
            $draft = Dod::with('items')->where('id', $request->query('id'))
                        ->where('user_id', Auth::id())
                        ->where('status', 'rascunho')
                        ->first();
        }

        return view('dods.create', compact('supridos', 'draft'));
    }

    /**
     * Salva o DOD como rascunho (Autosave)
     */
    public function autosave(Request $request)
    {
        // Validação mínima para rascunho
        $request->validate([
            'objeto' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $dodId = $request->input('dod_id');
            
            // Se já tem ID, atualiza. Senão, cria novo.
            if ($dodId) {
                $dod = Dod::where('id', $dodId)->where('user_id', Auth::id())->first();
                // Se não encontrar ou não for dono, talvez return error? 
                // Por hora vamos assumir que se o ID veio do front, é válido ou foi hackeado.
                // Melhor garantir que é rascunho.
                if (!$dod) {
                    return response()->json(['error' => 'DOD não encontrado ou acesso negado'], 404);
                }
                if (!in_array($dod->status, ['rascunho', 'devolvido', 'retorno_demandante'])) {
                     // Se já foi formalizado, não deve ser editado via autosave de rascunho
                    return response()->json(['error' => 'DOD já está formalizado'], 403);
                }
                
                $dod->update([
                    'objeto' => $request->objeto,
                    'justificativa' => $request->justificativa ?? '',
                ]);
            } else {
                $dod = Dod::create([
                    'user_id' => Auth::id(),
                    'suprimento_id' => null,
                    'status' => 'rascunho',
                    'objeto' => $request->objeto,
                    'justificativa' => $request->justificativa ?? '',
                ]);
            }

            // Salvar itens
            // Simplificação: removemos itens existentes e recriamos? 
            // Ou tentamos atualizar? Para rascunho, full replace pode ser mais fácil se a estrutura não for muito complexa, 
            // mas cuidado com IDs de orçamentos ou compras. Como é criação, não tem compras.
            // Mas PesquisaPreco é tabela separada.
            // Vamos fazer update ou create por index se possível, mas como a ordem pode mudar e itens podem ser removidos, delete/create pode ser melhor para consistency no rascunho.
            // PORÉM, PesquisaPreco está vinculada ao item. Se deletarmos o item, perdemos a pesquisa.
            
            // Melhor abordagem: Soft sync. 
            // O front envia todos os itens. 
            // Para simplificar o autosave: Vamos assumir que deletar e recriar itens é aceitável para rascunho INICIAL.
            // OBS: Se o usuário fez upload de PDF geral, ok. Se tiver PDF por item no futuro, isso seria problema.
            
            // Vamos tentar preservar os IDs se enviados?
            // O componente Alpine atual não parece rastear IDs de itens (são array local).
            // Então delete all items of this DOD and recreate is safer for the structure.

            $dod->items()->delete(); 

            if ($request->has('items') && is_array($request->items)) {
                foreach ($request->items as $index => $itemData) {
                    // Validar se tem dados mínimos
                    if (empty($itemData['descricao'])) continue;

                    $precosValidos = [];
                    if (isset($itemData['precos'])) {
                        foreach ($itemData['precos'] as $preco) {
                            if (!empty($preco['preco'])) { // Salva mesmo incompleto no rascunho
                                $precosValidos[] = $preco;
                            }
                        }
                    }
                    
                    $menorPreco = 0;
                    if (count($precosValidos) > 0) {
                        try {
                             $valores = array_map(function($p) { return floatval($p['preco']); }, $precosValidos);
                             $menorPreco = min($valores);
                        } catch (\Exception $e) { $menorPreco = 0; }
                    }

                    $dodItem = DodItem::create([
                        'dod_id' => $dod->id,
                        'numero_item' => $index + 1,
                        'descricao' => $itemData['descricao'],
                        'quantidade' => max(1, intval($itemData['quantidade'] ?? 0)),
                        'valor_unitario_estimado' => max(0, $menorPreco),
                        'justificativa_precos' => $itemData['justificativa_precos'] ?? null,
                    ]);

                    // Salvar Pesquisa de Preços
                    if (isset($itemData['precos'])) {
                        foreach ($itemData['precos'] as $precoData) {
                            if (!empty($precoData['cnpj']) || !empty($precoData['nome']) || !empty($precoData['preco'])) {
                                \App\Models\PesquisaPreco::create([
                                    'dod_item_id' => $dodItem->id,
                                    'nome_fornecedor' => $precoData['nome'] ?? 'Fornecedor',
                                    'cnpj_fornecedor' => preg_replace('/\D/', '', $precoData['cnpj'] ?? '00000000000000'),
                                    'preco_unitario' => floatval($precoData['preco'] ?? 0),
                                    'tipo_compra' => $precoData['tipo_compra'] ?? 'local',
                                    'forma_pagamento' => $precoData['forma_pagamento'] ?? 'cartao',
                                    'emite_nota_fiscal' => ($precoData['emite_nota_fiscal'] ?? 'sim') === 'sim',
                                    'justificativa' => $precoData['justificativa'] ?? null,
                                ]);
                            }
                        }
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true, 
                'dod_id' => $dod->id,
                'status' => 'rascunho'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Salva o DOD e seus Itens no Banco com Pesquisa de Preços (Formalização)
     */
    public function store(Request $request)
    {
        // Se vier dod_id, é update de rascunho para formal
        $dodId = $request->input('dod_id');
        $dod = null;
        if ($dodId) {
            $dod = Dod::where('id', $dodId)->where('user_id', Auth::id())->first();
        }

        $request->validate([
            'objeto' => 'required|string|min:5',
            'justificativa' => 'required|string|min:10',
            'items' => 'required|array|min:1',
            'items.*.descricao' => 'required|string',
            'items.*.quantidade' => 'required|integer|min:1',
            'items.*.valor_estimado' => 'nullable|numeric',
            'items.*.precos' => 'required|array|min:1',
            'items.*.precos.*.cnpj' => 'nullable|string',
            'items.*.precos.*.nome_fornecedor' => 'nullable|string',
            'items.*.precos.*.preco' => 'nullable|numeric|min:0',
            'items.*.justificativa_precos' => 'nullable|string',
            'orcamentos.*' => 'nullable|file|mimes:pdf|max:5120', // 5MB por PDF
        ]);

        // Valida que se tem menos de 3 preços válidos, justificativa é obrigatória
        foreach ($request->items as $index => $item) {
            $precosValidos = 0;
            if (isset($item['precos'])) {
                foreach ($item['precos'] as $preco) {
                    if (!empty($preco['cnpj']) && !empty($preco['nome_fornecedor']) && !empty($preco['preco']) && $preco['preco'] > 0) {
                        $precosValidos++;
                    }
                }
            }
            
            if ($precosValidos < 3 && empty($item['justificativa_precos'])) {
                return back()->withErrors([
                    "items.{$index}.justificativa_precos" => "Justificativa obrigatória quando há menos de 3 orçamentos válidos"
                ])->withInput();
            }
        }

        try {
            DB::beginTransaction();

            // Upload dos PDFs globais de orçamento
            $orcamentosPaths = [];
            // Se já tem DOD (veio do rascunho), preservar arquivos já enviados?
            // A lógica de anexar arquivos no create não suporta "arquivos já enviados" facilmente sem AJAX upload separado.
            // Vamos assumir que o upload é processado aqui. 
            // Se for rascunho, o upload via ajax seria ideal. 
            // simplificação: processa uploads enviados no form submit.
            
            if ($request->hasFile('orcamentos')) {
                foreach ($request->file('orcamentos') as $orcamento) {
                    if ($orcamento && $orcamento->isValid()) {
                        $path = $orcamento->store('orcamentos', 'public');
                        $orcamentosPaths[] = $path;
                    }
                }
            }
            
            // Mesclar caminhos novos com antigos se for rascunho? 
            // O modelo Dod não tem campo para 'paths' globais explícito no fillable original, mas vamos ver.
            // Ah, DodItem tem orcamentos_paths. O Dod tem orcamento_pdf (string).
            // Espera, no createDod anterior eu vi:
            // $orcamentosPaths[] = $path;
            // $dodItem = DodItem::create([ ... 'orcamentos_paths' => $orcamentosPaths, ... ]);
            // Os PDFs eram anexados em CADA ITEM? "recria" os paths para cada item.
            
            if (!$dod) {
                $dod = Dod::create([
                    'user_id' => Auth::id(),
                    'suprimento_id' => null,
                    'status' => 'em_analise',
                    'objeto' => $request->objeto,
                    'justificativa' => $request->justificativa,
                ]);
            } else {
                // Atualiza status para oficializar
                $dod->update([
                    'status' => 'em_analise',
                    'objeto' => $request->objeto,
                    'justificativa' => $request->justificativa,
                ]);
                $dod->items()->delete(); // Limpa itens antigos do rascunho para recriar corretos
            }

            foreach ($request->items as $index => $itemData) {
                // Coleta apenas preços válidos
                $precosValidos = [];
                if (isset($itemData['precos'])) {
                    foreach ($itemData['precos'] as $preco) {
                        if (!empty($preco['cnpj']) && !empty($preco['nome_fornecedor']) && !empty($preco['preco']) && $preco['preco'] > 0) {
                            $precosValidos[] = $preco;
                        }
                    }
                }
                
                // Calcula o menor preço
                $menorPreco = 0;
                if (count($precosValidos) > 0) {
                    $menorPreco = min(array_column($precosValidos, 'preco'));
                }
                
                $dodItem = DodItem::create([
                    'dod_id' => $dod->id,
                    'numero_item' => $index + 1,
                    'descricao' => $itemData['descricao'],
                    'quantidade' => $itemData['quantidade'],
                    'valor_unitario_estimado' => $menorPreco,
                    'codigo_contabil' => null,
                    'justificativa_precos' => $itemData['justificativa_precos'] ?? null,
                    'orcamentos_paths' => $orcamentosPaths, // PDFs globais
                ]);

                // Salva pesquisa de preços (apenas os válidos)
                foreach ($precosValidos as $preco) {
                    \App\Models\PesquisaPreco::create([
                        'dod_item_id' => $dodItem->id,
                        'cnpj_fornecedor' => preg_replace('/\D/', '', $preco['cnpj']), // Remove formatação
                        'nome_fornecedor' => $preco['nome_fornecedor'],
                        'preco_unitario' => $preco['preco'],
                        'tipo_compra' => $preco['tipo_compra'] ?? null,
                        'forma_pagamento' => $preco['forma_pagamento'] ?? null,
                        'emite_nota_fiscal' => isset($preco['emite_nota_fiscal']) && $preco['emite_nota_fiscal'] === 'sim',
                        'justificativa' => $preco['justificativa'] ?? null,
                    ]);
                }
            }

            DB::commit();

            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => 'dod_criado',
                'details' => 'DOD criado com pesquisa de preços',
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            return redirect()->route('dods.show', $dod)
                             ->with('success', 'DOD #' . $dod->id . ' criado com sucesso! A pesquisa de preços foi registrada.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro ao salvar: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Dod $dod)
    {
        $dod->load(['items', 'suprimento.user']);

        // Carrega logs do DOD e das compras (notas) relacionadas
        $dodLogs = ActivityLog::where('subject_type', Dod::class)
            ->where('subject_id', $dod->id)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get();

        $compraIds = $dod->items->flatMap(function($item) {
            return $item->compras->pluck('id');
        })->unique()->toArray();

        $compraLogs = [];
        if (!empty($compraIds)) {
            $compraLogs = ActivityLog::where('subject_type', \App\Models\Compra::class)
                ->whereIn('subject_id', $compraIds)
                ->with('user')
                ->orderBy('created_at', 'asc')
                ->get();
        }

        $logs = $dodLogs->concat($compraLogs)->sortBy('created_at')->values();

        // Carrega registros de retorno vinculados ao DOD
        $dodReturns = DodReturn::with('user')
            ->where('dod_id', $dod->id)
            ->orderBy('created_at', 'asc')
            ->get();

        return view('dods.show', compact('dod', 'logs', 'dodReturns'));
    }
    // Exibe a tela de análise para a DICOM
    public function editAnalise(Dod $dod)
    {
        // Segurança: Só DICOM ou gestor pode acessar
        // $dod já é injetado via Route Model Binding
        // Segurança: Só DICOM/gestor pode acessar — via policy
        $this->authorize('analyze', $dod);

        
        // Busca lista de supridos e os seus suprimentos que estão ativos e em execução
        $supridos = User::where('role', 'suprido')
            ->with(['suprimentos' => function($q) {
                $today = now()->toDateString();
                $q->where('status', 'em_execucao')
                  ->whereDate('data_inicio', '<=', $today)
                  ->whereDate('data_fim', '>=', $today);
            }])->get();

        // Busca as classificações de despesa ativas
        $naturezas = \App\Models\ClassificacaoOrcamentaria::where('ativo', true)
            ->orderBy('elemento')
            ->orderBy('codigo')
            ->get();

        return view('dods.analise', compact('dod', 'supridos', 'naturezas'));
    }

    // Salva a classificação e muda status
    public function updateAnalise(Request $request, Dod $dod)
    {
        $this->authorize('analyze', $dod);

        // Validação expandida para permitir edição dos itens
        $request->validate([
            'suprimento_id' => 'required|exists:suprimentos,id',
            'itens' => 'required|array',
            'itens.*.descricao' => 'required|string',
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.valor_unitario_estimado' => 'required|numeric|min:0.01',
            'itens.*.codigo_contabil' => 'required|string|max:20',
            'itens.*.subelemento' => 'nullable|regex:/^[0-9]{2}$/',
            'itens.*.subelemento_descricao' => 'required_with:itens.*.subelemento|nullable|string|max:255',
        ], [
            'itens.*.subelemento_descricao.required_with' => 'A descrição do subelemento é obrigatória quando o subelemento for informado.',
        ]);

        try {
            DB::beginTransaction();
            
            // Não permite edição de itens se o DOD já estiver incluído em prestação enviada
            $isLocked = \App\Models\PrestacaoContas::whereHas('dods', function($q) use ($dod){
                $q->where('dod_id', $dod->id);
            })->where('status', '!=', 'rascunho')->exists();
            if ($isLocked) {
                return back()->withErrors('Este DOD já foi incluído em uma prestação enviada e não pode ser editado.');
            }

            // 1. Vincula Suprimento escolhido pelo DICOM
            $suprimento = \App\Models\Suprimento::findOrFail($request->suprimento_id);

            // Segurança: o suprimento deve estar em execução
            if ($suprimento->status !== 'em_execucao') {
                throw new \Exception('O suprimento selecionado não está em execução e não pode ser vinculado.');
            }

            $dod->suprimento_id = $suprimento->id;
            $dod->status = 'aguardando_suprido';
            $dod->save();

            // 2. ATUALIZAÇÃO DOS ITENS (Edição permitida)
            foreach ($request->itens as $itemId => $dados) {
                $item = DodItem::findOrFail($itemId);

                // Captura estado antes da alteração
                $before = $item->only(['descricao', 'quantidade', 'valor_unitario_estimado', 'codigo_contabil', 'subelemento', 'subelemento_descricao']);

                // Normaliza codigo_contabil removendo pontos
                $codigoContabil = preg_replace('/\D/', '', $dados['codigo_contabil']);

                $updateData = [
                    'descricao' => $dados['descricao'],
                    'quantidade' => $dados['quantidade'],
                    'valor_unitario_estimado' => $dados['valor_unitario_estimado'],
                    'codigo_contabil' => $codigoContabil,
                    'subelemento' => $dados['subelemento'] ?? null,
                    'subelemento_descricao' => $dados['subelemento_descricao'] ?? null,
                ];
                
                $item->update($updateData);

                // Validar que o subelemento existe no banco (não cria mais aqui)
                if (!empty($dados['subelemento'])) {
                    $elemento = substr($codigoContabil, 0, 6);
                    
                    $subelementoRegistro = \App\Models\Subelemento::where('elemento', $elemento)
                        ->where('subelemento', $dados['subelemento'])
                        ->first();
                    
                    if (!$subelementoRegistro) {
                        throw new \Exception("Subelemento {$dados['subelemento']} não cadastrado para o elemento {$elemento}. Cadastre-o no painel de Classificações antes de usar.");
                    }
                    
                    // Usa a descrição do banco, não a que veio do formulário
                    $item->update(['subelemento_descricao' => $subelementoRegistro->descricao]);
                }

                // Estado depois da alteração
                $after = $item->only(['descricao', 'quantidade', 'valor_unitario_estimado', 'codigo_contabil', 'subelemento', 'subelemento_descricao']);

                ActivityLog::create([
                    'loggable_type' => DodItem::class,
                    'loggable_id' => $item->id,
                    'user_id' => Auth::id(),
                    'action' => 'dod_item_editado',
                    'details' => json_encode(['before' => $before, 'after' => $after], JSON_UNESCAPED_UNICODE),
                    'setor' => Auth::user()->lotacao ?? null,
                ]);
            }

            DB::commit();

            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => 'dod_analisado_vinculado_suprimento',
                'details' => "Suprimento: {$suprimento->id}; Suprido: " . ($suprimento->user->name ?? $suprimento->user_id),
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            return redirect()->route('dods.index')->with('success', 'DOD Analisado, Editado e Encaminhado!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro: ' . $e->getMessage());
        }
    }

    // DICOM returns the DOD to the Demandante (origem) with a mandatory observation
    public function returnToDemandante(Request $request, Dod $dod)
    {
        $this->authorize('returnToDemandante', $dod);

        $request->validate([
            'observacao' => 'required|string|min:5'
        ]);

        // Persist the return as a DodReturn record
        $fromRole = Auth::user()->role;
        $dodReturn = DodReturn::create([
            'dod_id' => $dod->id,
            'user_id' => Auth::id(),
            'from_role' => $fromRole,
            'to_role' => 'demandante',
            'observacao' => $request->observacao,
        ]);

        // Append observation to justificativa for compatibility/traceability
        $dod->justificativa .= "\n\n[RETORNO DICOM]: " . $request->observacao;
        $dod->status = 'retorno_demandante';
        $dod->save();

        ActivityLog::create([
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'user_id' => Auth::id(),
            'action' => 'dod_returned_to_demandante',
            'details' => json_encode(['return_id' => $dodReturn->id, 'observacao' => $request->observacao], JSON_UNESCAPED_UNICODE),
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('dods.index')->with('success', 'DOD retornado para Demandante com a observação.');
    }

    // Suprido returns the DOD for DICOM with a mandatory observation
    public function returnToDicom(Request $request, Dod $dod)
    {
        $this->authorize('returnToDicom', $dod);

        $request->validate([
            'observacao' => 'required|string|min:5'
        ]);

        // Persist record of return
        $fromRole = Auth::user()->role;
        $dodReturn = DodReturn::create([
            'dod_id' => $dod->id,
            'user_id' => Auth::id(),
            'from_role' => $fromRole,
            'to_role' => 'dicom',
            'observacao' => $request->observacao,
        ]);

        $dod->justificativa .= "\n\n[RETORNO SUPRIDO -> DICOM]: " . $request->observacao;
        $dod->status = 'retorno_dicom';
        $dod->save();

        ActivityLog::create([
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'user_id' => Auth::id(),
            'action' => 'dod_returned_to_dicom',
            'details' => json_encode(['return_id' => $dodReturn->id, 'observacao' => $request->observacao], JSON_UNESCAPED_UNICODE),
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('dods.index')->with('success', 'DOD retornado para DICOM com a observação.');
    }

    // Suprido devolve DOD ao gestor após aceite/aprovação
    public function returnToGestor(Request $request, Dod $dod)
    {
        $dod->load(['suprimento', 'items']);
        $this->authorize('returnToGestor', $dod);

        $request->validate([
            'justificativa' => 'required|string|min:10'
        ], [
            'justificativa.required' => 'A justificativa da devolução é obrigatória.',
            'justificativa.min' => 'A justificativa deve ter no mínimo 10 caracteres.'
        ]);

        try {
            DB::beginTransaction();

            // Verifica se DOD já está em prestação enviada
            $isLocked = \App\Models\PrestacaoContas::whereHas('dods', function($q) use ($dod){
                $q->where('dod_id', $dod->id);
            })->where('status', '!=', 'rascunho')->exists();
            
            if ($isLocked) {
                return back()->withErrors('Este DOD já foi incluído em uma prestação enviada e não pode ser devolvido.');
            }

            // Desbloqueia o saldo se estava aprovado_para_compra
            if ($dod->status === 'aprovado_para_compra') {
                $totaisPorNatureza = [];
                foreach ($dod->items as $item) {
                    $natureza = $item->natureza;
                    $valorItem = $item->quantidade * $item->valor_unitario_estimado;

                    if (!isset($totaisPorNatureza[$natureza])) {
                        $totaisPorNatureza[$natureza] = 0;
                    }
                    $totaisPorNatureza[$natureza] += $valorItem;
                }

                foreach ($totaisPorNatureza as $natureza => $valorBloqueado) {
                    $saldo = \App\Models\Saldo::where('suprimento_id', $dod->suprimento_id)
                                              ->where('natureza_despesa', $natureza)
                                              ->lockForUpdate()
                                              ->first();

                    if ($saldo) {
                        $saldo->bloqueado -= $valorBloqueado;
                        $saldo->save();
                    }
                }
            }

            // Registra a devolução
            $fromRole = Auth::user()->role;
            $dodReturn = DodReturn::create([
                'dod_id' => $dod->id,
                'user_id' => Auth::id(),
                'from_role' => $fromRole,
                'to_role' => 'gestor',
                'observacao' => $request->justificativa,
            ]);

            $dod->justificativa .= "\n\n[DEVOLUÇÃO SUPRIDO -> GESTOR]: " . $request->justificativa;
            $dod->status = 'retorno_dicom'; // Volta para análise do gestor
            $dod->save();

            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => 'dod_devolvido_ao_gestor',
                'details' => json_encode(['return_id' => $dodReturn->id, 'justificativa' => $request->justificativa], JSON_UNESCAPED_UNICODE),
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            DB::commit();
            return redirect()->route('dods.index')->with('success', 'DOD devolvido ao gestor. O saldo foi desbloqueado.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro ao devolver DOD: ' . $e->getMessage());
        }
    }

    // Exibe a tela para o Suprido conferir
    public function showAceite(Dod $dod)
    {
        $dod->load('items');
        $this->authorize('acceptPurchase', $dod);

        return view('dods.aceite', compact('dod'));
    }

    // Realiza o bloqueio do saldo
    public function storeAceite(Request $request, Dod $dod)
    {
        $dod->load(['items', 'suprimento']);
        $this->authorize('acceptPurchase', $dod);

        try {
            DB::beginTransaction();

            // 1. Agrupar totais por Natureza de Despesa (ex: soma tudo que é 339030)
            $totaisPorNatureza = [];
            foreach ($dod->items as $item) {
                // Pega os 6 primeiros dígitos (elemento)
                $natureza = $item->natureza;
                $valorItem = $item->quantidade * $item->valor_unitario_estimado;

                if (!isset($totaisPorNatureza[$natureza])) {
                    $totaisPorNatureza[$natureza] = 0;
                }
                $totaisPorNatureza[$natureza] += $valorItem;
            }

            // 2. Verificar e Bloquear Saldo para cada natureza
            foreach ($totaisPorNatureza as $natureza => $valorNecessario) {
                $saldo = \App\Models\Saldo::where('suprimento_id', $dod->suprimento_id)
                                          ->where('natureza_despesa', $natureza)
                                          ->lockForUpdate() // Trava o banco para evitar concorrência
                                          ->first();

                if (!$saldo) {
                    throw new \Exception("Não existe saldo cadastrado para a natureza $natureza na sua carteira.");
                }

                // Cálculo do disponível (Limite - Bloqueado - Gasto)
                $disponivel = $saldo->valor_total - $saldo->valor_bloqueado - $saldo->valor_executado;

                if ($disponivel < $valorNecessario) {
                    throw new \Exception("Saldo Insuficiente na natureza $natureza. Necessário: R$ $valorNecessario. Disponível: R$ $disponivel.");
                }

                // Se tem saldo, bloqueia!
                $saldo->valor_bloqueado += $valorNecessario;
                $saldo->save();
            }

            // 3. Atualiza status do DOD
            $dod->status = 'aguardando_ordenador'; 
            
            $dod->save();

            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => 'suprido_aceitou_e_bloqueou',
                'details' => json_encode($totaisPorNatureza),
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            DB::commit();
            return redirect()->route('dods.index')->with('success', 'DOD Aceito! Saldo bloqueado com sucesso.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }
    // Tela do Ordenador
    public function showOrdenador(Dod $dod)
    {
        $selected = Auth::user()->role;
            if (!in_array($selected, ['ordenador', 'gestor'])) abort(403);
        
        $dod->load(['items', 'user', 'suprimento.user']);
        return view('dods.ordenador', compact('dod'));
    }

    // Lógica de Aprovação/Rejeição
    public function storeOrdenador(Request $request, Dod $dod)
    {
        $selected = Auth::user()->role;
            if (!in_array($selected, ['ordenador', 'gestor'])) abort(403);

        $dod->load('items');
        $acao = $request->input('acao'); // 'aprovar' ou 'rejeitar'

        try {
            DB::beginTransaction();

            if ($acao == 'aprovar') {
                // Caminho Feliz: Vai para o Suprido comprar
                $dod->status = 'aprovado_para_compra';
                $dod->save();
                ActivityLog::create([
                    'loggable_type' => Dod::class,
                    'loggable_id' => $dod->id,
                    'user_id' => Auth::id(),
                    'action' => 'ordenador_aprovou',
                    'details' => 'Aprovado pelo ordenador',
                    'setor' => Auth::user()->lotacao ?? null,
                ]);
                $msg = 'DOD Aprovado! Suprido autorizado a comprar.';
            } 
            else {
                // Caminho Triste: Rejeição
                $request->validate(['motivo_rejeicao' => 'required|min:5']);

                // 1. Estorno do Saldo (Devolve para Disponível)
                // Recalcula o valor que estava bloqueado
                foreach ($dod->items as $item) {
                    $natureza = $item->natureza;
                    $valorBloqueado = $item->quantidade * $item->valor_unitario_estimado;

                    $saldo = \App\Models\Saldo::where('suprimento_id', $dod->suprimento_id)
                                              ->where('natureza_despesa', $natureza)
                                              ->first();
                    
                    // Tira do bloqueado (volta a ficar disponível)
                    $saldo->valor_bloqueado -= $valorBloqueado;
                    $saldo->save();
                }

                // 2. Registra motivo e devolve para DICOM
                // (Idealmente teríamos uma tabela de logs/histórico, mas vamos salvar no próprio DOD por enquanto ou concatenar na justificativa)
                $dod->justificativa .= "\n\n[OBS ORDENADOR]: " . $request->motivo_rejeicao;
                $dod->status = 'rejeitado_ordenador';
                $dod->save();
                ActivityLog::create([
                    'loggable_type' => Dod::class,
                    'loggable_id' => $dod->id,
                    'user_id' => Auth::id(),
                    'action' => 'ordenador_rejeitou',
                    'details' => "Motivo: {$request->motivo_rejeicao}",
                    'setor' => Auth::user()->lotacao ?? null,
                ]);
                
                $msg = 'DOD Rejeitado e devolvido para DICOM. Saldo estornado ao Suprido.';
            }

            DB::commit();
            return redirect()->route('dods.index')->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }
    // Tela de Correção da DICOM
    public function editCorrecao(Dod $dod)
    {
        $selected = Auth::user()->role;
        if (!in_array($selected, ['gestor', 'dicom'])) abort(403);
        
        $dod->load('items');
        
        // Busca classificações ativas
        $naturezas = \App\Models\ClassificacaoOrcamentaria::where('ativo', true)
            ->orderBy('elemento')
            ->orderBy('codigo')
            ->get();
            
        return view('dods.correcao', compact('dod', 'naturezas'));
    }

    // Edit a DOD as a Demandante (after being returned by DICOM)
    // Edit a DOD as a Demandante (only if Draft or Returned)
    public function edit(Dod $dod)
    {
        $dod->load(['items.pesquisaPrecos']);
        $this->authorize('edit', $dod);

        if (!in_array($dod->status, ['rascunho', 'devolvido', 'retorno_demandante'])) {
             abort(403, 'Apenas rascunhos ou DODs devolvidos podem ser editados.');
        }

        return view('dods.edit', compact('dod'));
    }

    // Processa a Correção (Reenviar ou Cancelar)
    // ATUALIZAÇÃO: Método de Correção (Pós-Rejeição)
    public function updateCorrecao(Request $request, Dod $dod)
    {
        $selected = Auth::user()->role;
        if (!in_array($selected, ['gestor', 'dicom'])) abort(403);
        
        $acao = $request->input('acao');

        if ($acao == 'cancelar') {
            $dod->status = 'cancelado';
            $dod->save();
            return redirect()->route('dods.index')->with('success', 'DOD Cancelado definitivamente.');
        }

        // Se for reenviar, primeiro validamos os dados editados
        $request->validate([
            'justificativa' => 'required|string',
            'itens' => 'required|array',
            'itens.*.descricao' => 'required|string',
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.valor_unitario_estimado' => 'required|numeric|min:0.01',
            'itens.*.codigo_contabil' => 'required|string|max:20',
            'itens.*.subelemento' => 'nullable|regex:/^[0-9]{2}$/',
            'itens.*.subelemento_descricao' => 'required_with:itens.*.subelemento|nullable|string|max:255',
        ], [
            'itens.*.subelemento_descricao.required_with' => 'A descrição do subelemento é obrigatória quando o subelemento for informado.',
        ]);

        // Antes de permitir edição de itens, verificar se o DOD já foi incluído em prestação enviada
        $isLocked = \App\Models\PrestacaoContas::whereHas('dods', function($q) use ($dod){
            $q->where('dod_id', $dod->id);
        })->where('status', '!=', 'rascunho')->exists();
        if ($isLocked) {
            return back()->withErrors('Este DOD já foi incluído em uma prestação enviada e não pode ser editado.');
        }

        try {
            DB::beginTransaction();

            // 1. Atualiza Justificativa e Status
            $dod->justificativa = $request->justificativa; // Permite editar justificativa
            $dod->status = 'aguardando_suprido'; // Volta para o Suprido aceitar o novo valor
            $dod->save();

            // 2. Atualiza os Itens
            foreach ($request->itens as $itemId => $dados) {
                $item = DodItem::findOrFail($itemId);

                $before = $item->only(['descricao', 'quantidade', 'valor_unitario_estimado', 'codigo_contabil', 'subelemento', 'subelemento_descricao']);

                // Normaliza codigo_contabil removendo pontos
                $codigoContabil = preg_replace('/\D/', '', $dados['codigo_contabil']);

                $updateData = [
                    'descricao' => $dados['descricao'],
                    'quantidade' => $dados['quantidade'],
                    'valor_unitario_estimado' => $dados['valor_unitario_estimado'],
                    'codigo_contabil' => $codigoContabil,
                    'subelemento' => $dados['subelemento'] ?? null,
                    'subelemento_descricao' => $dados['subelemento_descricao'] ?? null,
                ];
                
                $item->update($updateData);

                // Validar que o subelemento existe no banco (não cria mais aqui)
                if (!empty($dados['subelemento'])) {
                    $elemento = substr($codigoContabil, 0, 6);
                    
                    $subelementoRegistro = \App\Models\Subelemento::where('elemento', $elemento)
                        ->where('subelemento', $dados['subelemento'])
                        ->first();
                    
                    if (!$subelementoRegistro) {
                        throw new \Exception("Subelemento {$dados['subelemento']} não cadastrado para o elemento {$elemento}. Cadastre-o no painel de Classificações antes de usar.");
                    }
                    
                    // Usa a descrição do banco, não a que veio do formulário
                    $item->update(['subelemento_descricao' => $subelementoRegistro->descricao]);
                }

                $after = $item->only(['descricao', 'quantidade', 'valor_unitario_estimado', 'codigo_contabil', 'subelemento', 'subelemento_descricao']);

                ActivityLog::create([
                    'loggable_type' => DodItem::class,
                    'loggable_id' => $item->id,
                    'user_id' => Auth::id(),
                    'action' => 'dod_item_editado',
                    'details' => json_encode(['before' => $before, 'after' => $after], JSON_UNESCAPED_UNICODE),
                    'setor' => Auth::user()->lotacao ?? null,
                ]);
            }

            DB::commit();
            return redirect()->route('dods.index')->with('success', 'DOD Corrigido e Reenviado ao Suprido.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro: ' . $e->getMessage());
        }
    }

    // Update the DOD by the Demandante (after a return)
    public function update(Request $request, Dod $dod)
    {
        $selected = Auth::user()->role;
        // Permite Owner ou Gestor? Regra: Demandante edita.
        if (Auth::id() !== $dod->user_id && $selected !== 'gestor') abort(403);
        
        // Status Check
        if (!in_array($dod->status, ['rascunho', 'devolvido', 'retorno_demandante', 'em_analise'])) {
             // Strict check for Demandante: Cannot edit if already formal/in analysis
             if ($selected !== 'gestor' && $dod->status == 'em_analise') {
                 abort(403, 'DOD já enviado para análise.');
             }
        }

        $request->validate([
            'objeto' => 'required|string|min:5',
            'justificativa' => 'required|string|min:10',
            'items' => 'required|array|min:1',
            'items.*.descricao' => 'required|string',
            'items.*.quantidade' => 'required|integer|min:1',
            // 'items.*.precos' => 'required|array|min:1', 
            'orcamentos.*' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        try {
            DB::beginTransaction();
            
            // Upload New PDFs
            $newOrcamentosPaths = [];
            if ($request->hasFile('orcamentos')) {
                foreach ($request->file('orcamentos') as $orcamento) {
                    if ($orcamento && $orcamento->isValid()) {
                        $path = $orcamento->store('orcamentos', 'public');
                        $newOrcamentosPaths[] = $path;
                    }
                }
            }

            // Merge with existing paths from the first item (if exists)
            $existingPaths = [];
            if ($dod->items->isNotEmpty()) {
                $existingPaths = $dod->items->first()->orcamentos_paths ?? [];
            }
            if (!is_array($existingPaths)) $existingPaths = [];
            
            $mergedPaths = array_merge($existingPaths, $newOrcamentosPaths);

            $dod->update([
                'objeto' => $request->objeto,
                'justificativa' => $request->justificativa,
                'status' => 'em_analise', // Re-formaliza (Envia)
            ]);

            // Recreate Items strategy
            $dod->items()->delete();

            foreach ($request->items as $index => $itemData) {
                $precosValidos = [];
                if (isset($itemData['precos'])) {
                    foreach ($itemData['precos'] as $preco) {
                        if (!empty($preco['cnpj']) && !empty($preco['nome_fornecedor']) && !empty($preco['preco']) && $preco['preco'] > 0) {
                            $precosValidos[] = $preco;
                        }
                    }
                }
                
                $menorPreco = 0;
                if (count($precosValidos) > 0) {
                     $valores = array_map(function($p) { return floatval($p['preco']); }, $precosValidos);
                     $menorPreco = min($valores);
                }

                $dodItem = DodItem::create([
                    'dod_id' => $dod->id,
                    'numero_item' => $index + 1,
                    'descricao' => $itemData['descricao'],
                    'quantidade' => max(1, intval($itemData['quantidade'] ?? 0)),
                    'valor_unitario_estimado' => max(0, $menorPreco),
                    'justificativa_precos' => $itemData['justificativa_precos'] ?? null,
                    'orcamentos_paths' => $mergedPaths, 
                ]);

                foreach ($precosValidos as $preco) {
                    \App\Models\PesquisaPreco::create([
                        'dod_item_id' => $dodItem->id,
                        'nome_fornecedor' => $preco['nome_fornecedor'],
                        'cnpj_fornecedor' => preg_replace('/\D/', '', $preco['cnpj']),
                        'preco_unitario' => floatval($preco['preco']),
                    ]);
                }
            }

            DB::commit();
            
            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => 'dod_reenviado_pelo_demandante',
                'details' => 'Demandante editou e reenviou o DOD',
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            return redirect()->route('dods.index')->with('success', 'DOD Atualizado e Enviado com Sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro ao atualizar: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove o DOD (Apenas Rascunho)
     */
    public function destroy(Dod $dod)
    {
        $user = Auth::user();

        // 1. Verifica se é dono ou admin
        $isOwner = $dod->user_id === $user->id;
        $isAdmin = in_array($user->selectedProfile() ?? $user->role, ['admin']);

        if (!$isOwner && !$isAdmin) {
             abort(403, 'Acesso negado.');
        }

        // 2. Verifica status
        if ($dod->status !== 'rascunho') {
             return back()->with('error', 'Apenas rascunhos podem ser excluídos.');
        }

        try {
            DB::beginTransaction();

            // Limpa arquivos anexados (PDFs de orçamento)
            foreach($dod->items as $item) {
                 if (!empty($item->orcamentos_paths)) {
                     foreach($item->orcamentos_paths as $path) {
                         Storage::disk('public')->delete($path);
                     }
                 }
                 // Remove preços
                 $item->pesquisaPrecos()->delete();
                 // Remove item
                 $item->delete();
            }

            $dod->delete();
            
            DB::commit();

            return redirect()->route('dods.index')->with('success', 'Rascunho excluído com sucesso.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao excluir: ' . $e->getMessage());
        }
    }

    // Tela de Registro de Compra
    public function editCompra(Dod $dod)
    {
        $dod->load('items');
        // Segurança: Apenas o Suprido dono do suprimento pode acessar
        $selected = Auth::user()->role;
        if ($dod->suprimento->user_id != Auth::id() && $selected != 'gestor') {
            abort(403, 'Acesso negado. Este suprimento não é seu.');
        }

        return view('dods.compra', compact('dod'));
    }

    // Salvar Compra e Ajustar Saldo
    public function storeCompra(Request $request, Dod $dod)
    {
        $request->validate([
            'dod_item_id' => 'required|exists:dod_items,id',
            'quantidade_comprada' => 'required|integer|min:1',
            'nf_numero' => 'required|string',
            'data_compra' => 'required|date',
            'fornecedor_nome' => 'required|string',
            'fornecedor_cnpj' => 'required|string',
            'valor_real' => 'required|numeric|min:0.01',
            'nf_arquivo' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        try {
            DB::beginTransaction();
            
            $item = DodItem::with('dod.suprimento')->findOrFail($request->dod_item_id);
            $dod = $item->dod;
            
            // Segurança: somente o dono do suprimento (ou gestor) pode registrar compra
            $selected = Auth::user()->role;
            if (!$dod->suprimento || ($dod->suprimento->user_id != Auth::id() && $selected != 'gestor')) {
                abort(403);
            }

            // Verificar se não excede a quantidade restante
            $quantidadeRestante = $item->quantidade - $item->quantidade_comprada;
            if ($request->quantidade_comprada > $quantidadeRestante) {
                throw new \Exception("Quantidade excede o restante a comprar ({$quantidadeRestante}).");
            }

            // Upload do arquivo NF
            $nfArquivoPath = null;
            if ($request->hasFile('nf_arquivo')) {
                $nfArquivoPath = $request->file('nf_arquivo')->store('notas_fiscais', 'public');
            }

            // Criar registro da compra
            $compra = \App\Models\Compra::create([
                'dod_item_id' => $item->id,
                'quantidade_comprada' => $request->quantidade_comprada,
                'fornecedor_cnpj' => $request->fornecedor_cnpj,
                'fornecedor_nome' => $request->fornecedor_nome,
                'data_compra' => $request->data_compra,
                'valor_real' => $request->valor_real,
                'nf_numero' => $request->nf_numero,
                'nf_arquivo' => $nfArquivoPath,
                'atestado' => false,
            ]);

            // Ajuste de saldo proporcional à quantidade comprada
            $natureza = $item->natureza;
            $saldo = \App\Models\Saldo::where('suprimento_id', $dod->suprimento_id)
                                      ->where('natureza_despesa', $natureza)
                                      ->lockForUpdate()
                                      ->first();

            $valorBloqueadoProporcional = ($item->valor_unitario_estimado * $request->quantidade_comprada);
            $valorReal = $request->valor_real;

            // Calcula o disponível atual
            $disponivelAtual = $saldo->valor_total - $saldo->valor_bloqueado - $saldo->valor_executado;

            // Se o valor real for maior que o bloqueado, precisa ter saldo disponível
            if ($valorReal > $valorBloqueadoProporcional) {
                $diferenca = $valorReal - $valorBloqueadoProporcional;
                if ($disponivelAtual < $diferenca) {
                    throw new \Exception("Saldo insuficiente para cobrir a diferença de valor.");
                }
            }

            $saldo->valor_bloqueado -= $valorBloqueadoProporcional;
            $saldo->valor_executado += $valorReal;
            $saldo->save();

            ActivityLog::create([
                'loggable_type' => \App\Models\Compra::class,
                'loggable_id' => $compra->id,
                'user_id' => Auth::id(),
                'action' => 'compra_criada',
                'details' => json_encode([
                    'nf_numero' => $request->nf_numero,
                    'quantidade' => $request->quantidade_comprada,
                    'valor' => $request->valor_real,
                    'fornecedor' => $request->fornecedor_nome,
                ], JSON_UNESCAPED_UNICODE),
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            // Se todas as compras do DOD estão completas, mudar status
            $item->refresh();
            if ($dod->items->every(fn($i) => $i->totalmente_comprado)) {
                $dod->status = 'comprado';
                $dod->save();
                
                ActivityLog::create([
                    'loggable_type' => Dod::class,
                    'loggable_id' => $dod->id,
                    'user_id' => Auth::id(),
                    'action' => 'dod_totalmente_comprado',
                    'details' => "Todos os itens foram comprados",
                    'setor' => Auth::user()->lotacao ?? null,
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Nota fiscal registrada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro: ' . $e->getMessage());
        }
    }

    // Atestar uma compra (nota) específica — ação do demandante
    public function atestarCompra(Request $request, $compraId)
    {
        $compra = \App\Models\Compra::with('dodItem.dod')->findOrFail($compraId);
        $dod = $compra->dodItem->dod;

        // Segurança: apenas o demandante original do DOD pode atestar
        $selected = Auth::user()->role;
        if ($dod->user_id != Auth::id() && $selected != 'gestor') abort(403);

        // Valida se ainda é possível atestar (compra registrada)
        if (!$compra) return back()->withErrors('Compra não encontrada.');

        $request->validate([
            'observacao_ateste' => 'nullable|string|max:1000'
        ]);

        $compra->atestado = true;
        $compra->atestado_por = Auth::id();
        $compra->atestado_em = now();
        $compra->observacao_ateste = $request->observacao_ateste ?? null;
        $compra->save();

        ActivityLog::create([
            'loggable_type' => \App\Models\Compra::class,
            'loggable_id' => $compra->id,
            'user_id' => Auth::id(),
            'action' => 'compra_atestada',
            'details' => "Compra (NF {$compra->nf_numero}) atestada pelo demandante",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return back()->with('success', 'Nota atestada com sucesso.');
    }

    // Permitir ao suprido editar os dados da compra (antes do envio da prestação)
    public function updateCompra(Request $request, $compraId)
    {
        try {
            DB::beginTransaction();
            
            $compra = \App\Models\Compra::with('dodItem.dod.suprimento')->findOrFail($compraId);
            $item = $compra->dodItem;
            $dod = $item->dod;

            // Somente o dono do suprimento pode editar
            $suprimento = $dod->suprimento;
            $selected = Auth::user()->role;
            if (!$suprimento || ($suprimento->user_id != Auth::id() && $selected != 'gestor')) abort(403);

            // Não permitir edição se já atestado
            if ($compra->atestado) {
                return back()->withErrors('Não é possível editar uma nota fiscal já atestada.');
            }

            $request->validate([
                'quantidade_comprada' => 'required|integer|min:1',
                'fornecedor_nome' => 'required|string',
                'fornecedor_cnpj' => 'required|string',
                'data_compra' => 'required|date',
                'valor_real' => 'required|numeric|min:0.01',
                'nf_numero' => 'required|string',
                'nf_arquivo' => 'nullable|file|mimes:pdf|max:5120',
            ]);

            // Verificar quantidade disponível (incluindo a quantidade atual da compra)
            $quantidadeRestante = $item->quantidade - $item->quantidade_comprada + $compra->quantidade_comprada;
            if ($request->quantidade_comprada > $quantidadeRestante) {
                throw new \Exception("Quantidade excede o restante disponível ({$quantidadeRestante}).");
            }

            $before = $compra->only(['quantidade_comprada', 'fornecedor_nome', 'fornecedor_cnpj', 'data_compra', 'valor_real', 'nf_numero']);

            // Reverter ajustes antigos de saldo
            $natureza = $item->natureza;
            $saldo = \App\Models\Saldo::where('suprimento_id', $dod->suprimento_id)
                                      ->where('natureza_despesa', $natureza)
                                      ->lockForUpdate()
                                      ->first();

            $valorBloqueadoAnterior = ($item->valor_unitario_estimado * $compra->quantidade_comprada);
            $valorRealAnterior = $compra->valor_real;

            // Reverter
            $saldo->valor_bloqueado += $valorBloqueadoAnterior;
            $saldo->valor_executado -= $valorRealAnterior;
            
            if ($valorRealAnterior > $valorBloqueadoAnterior) {
                $diferenca = $valorRealAnterior - $valorBloqueadoAnterior;
                $saldo->disponivel += $diferenca;
            } else {
                $diferenca = $valorBloqueadoAnterior - $valorRealAnterior;
                $saldo->disponivel -= $diferenca;
            }

            // Aplicar novos ajustes
            $valorBloqueadoNovo = ($item->valor_unitario_estimado * $request->quantidade_comprada);
            $valorRealNovo = $request->valor_real;

            if ($valorRealNovo > $valorBloqueadoNovo) {
                $diferenca = $valorRealNovo - $valorBloqueadoNovo;
                if ($saldo->disponivel < $diferenca) {
                    throw new \Exception("Saldo insuficiente para cobrir a diferença de valor.");
                }
                $saldo->disponivel -= $diferenca;
            } else {
                $diferenca = $valorBloqueadoNovo - $valorRealNovo;
                $saldo->disponivel += $diferenca;
            }

            $saldo->valor_bloqueado -= $valorBloqueadoNovo;
            $saldo->valor_executado += $valorRealNovo;
            $saldo->save();

            // Upload do novo arquivo se fornecido
            if ($request->hasFile('nf_arquivo')) {
                // Remove arquivo anterior
                if ($compra->nf_arquivo && \Storage::disk('public')->exists($compra->nf_arquivo)) {
                    \Storage::disk('public')->delete($compra->nf_arquivo);
                }
                $nfArquivoPath = $request->file('nf_arquivo')->store('notas_fiscais', 'public');
                $compra->nf_arquivo = $nfArquivoPath;
            }

            // Atualizar compra
            $compra->update([
                'quantidade_comprada' => $request->quantidade_comprada,
                'fornecedor_nome' => $request->fornecedor_nome,
                'fornecedor_cnpj' => $request->fornecedor_cnpj,
                'data_compra' => $request->data_compra,
                'valor_real' => $request->valor_real,
                'nf_numero' => $request->nf_numero,
            ]);

            ActivityLog::create([
                'loggable_type' => \App\Models\Compra::class,
                'loggable_id' => $compra->id,
                'user_id' => Auth::id(),
                'action' => 'compra_editada',
                'details' => json_encode(['before' => $before, 'after' => $compra->only(['quantidade_comprada', 'fornecedor_nome', 'fornecedor_cnpj', 'data_compra', 'valor_real', 'nf_numero'])], JSON_UNESCAPED_UNICODE),
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            DB::commit();
            return back()->with('success', 'Nota fiscal atualizada com sucesso!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro: ' . $e->getMessage());
        }
    }

    /**
     * Upload/Atualiza o orçamento PDF do DOD
     */
    public function uploadOrcamento(Request $request, $id)
    {
        $dod = Dod::findOrFail($id);
        
        // Apenas demandante pode alterar antes do aceite do suprido
        if ($dod->user_id !== Auth::id()) {
            return back()->withErrors('Você não tem permissão para alterar este orçamento.');
        }

        // Após aceite do suprido e envio ao ordenador, não pode mais alterar o orçamento inicial
        if (in_array($dod->status, ['aprovado_ordenador', 'comprado'])) {
            return back()->withErrors('Não é possível alterar o orçamento nesta fase.');
        }

        $request->validate([
            'orcamento_pdf' => 'required|file|mimes:pdf|max:10240', // Max 10MB
        ]);

        try {
            // Remove arquivo anterior se existir
            if ($dod->orcamento_pdf && \Storage::disk('public')->exists($dod->orcamento_pdf)) {
                \Storage::disk('public')->delete($dod->orcamento_pdf);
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
    public function removeOrcamento($id)
    {
        $dod = Dod::findOrFail($id);
        
        // Apenas demandante pode remover antes do aceite do suprido
        if ($dod->user_id !== Auth::id()) {
            return back()->withErrors('Você não tem permissão para remover este orçamento.');
        }

        // Após aceite do suprido, não pode mais remover
        if (in_array($dod->status, ['aguardando_suprido', 'aprovado_ordenador', 'comprado'])) {
            return back()->withErrors('Não é possível remover o orçamento após o aceite do suprido.');
        }

        try {
            if ($dod->orcamento_pdf && \Storage::disk('public')->exists($dod->orcamento_pdf)) {
                \Storage::disk('public')->delete($dod->orcamento_pdf);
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
     * Upload do orçamento corrigido (apenas após aceite do suprido)
     */
    public function uploadOrcamentoCorrigido(Request $request, $id)
    {
        $dod = Dod::findOrFail($id);
        
        // Apenas demandante pode fazer upload
        if ($dod->user_id !== Auth::id()) {
            return back()->withErrors('Você não tem permissão para alterar este orçamento.');
        }

        // Só pode adicionar orçamento corrigido após aceite do suprido
        if (!in_array($dod->status, ['aguardando_suprido', 'aprovado_ordenador'])) {
            return back()->withErrors('Orçamento corrigido só pode ser enviado após aceite do suprido.');
        }

        $request->validate([
            'orcamento_corrigido_pdf' => 'required|file|mimes:pdf|max:10240',
        ]);

        try {
            // Remove arquivo anterior se existir
            if ($dod->orcamento_corrigido_pdf && \Storage::disk('public')->exists($dod->orcamento_corrigido_pdf)) {
                \Storage::disk('public')->delete($dod->orcamento_corrigido_pdf);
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

    // Excluir uma compra/nota fiscal
    public function destroyCompra($compraId)
    {
        try {
            DB::beginTransaction();
            
            $compra = \App\Models\Compra::with('dodItem.dod.suprimento')->findOrFail($compraId);
            $item = $compra->dodItem;
            $dod = $item->dod;
            
            // Segurança: somente o dono do suprimento (ou gestor) pode excluir
            $selected = Auth::user()->role;
            if (!$dod->suprimento || ($dod->suprimento->user_id != Auth::id() && $selected != 'gestor')) {
                abort(403);
            }

            // Não permitir exclusão se já atestado
            if ($compra->atestado) {
                return back()->withErrors('Não é possível excluir uma nota fiscal já atestada.');
            }

            // Reverter ajustes no saldo
            $natureza = $item->natureza;
            $saldo = \App\Models\Saldo::where('suprimento_id', $dod->suprimento_id)
                                      ->where('natureza_despesa', $natureza)
                                      ->lockForUpdate()
                                      ->first();

            $valorBloqueadoProporcional = ($item->valor_unitario_estimado * $compra->quantidade_comprada);
            $valorReal = $compra->valor_real;

            // Reverter os ajustes de saldo (apenas bloqueado e executado)
            $saldo->valor_bloqueado += $valorBloqueadoProporcional;
            $saldo->valor_executado -= $valorReal;
            $saldo->save();

            // Deletar arquivo se existir
            if ($compra->nf_arquivo && \Storage::disk('public')->exists($compra->nf_arquivo)) {
                \Storage::disk('public')->delete($compra->nf_arquivo);
            }

            ActivityLog::create([
                'loggable_type' => \App\Models\Compra::class,
                'loggable_id' => $compra->id,
                'user_id' => Auth::id(),
                'action' => 'compra_excluida',
                'details' => json_encode([
                    'nf_numero' => $compra->nf_numero,
                    'quantidade' => $compra->quantidade_comprada,
                    'valor' => $compra->valor_real,
                ], JSON_UNESCAPED_UNICODE),
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            $compra->delete();

            // Se o DOD estava como comprado e agora não está mais totalmente comprado
            $item->refresh();
            if ($dod->status === 'comprado' && !$dod->items->every(fn($i) => $i->totalmente_comprado)) {
                $dod->status = 'aprovado_para_compra';
                $dod->save();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Nota fiscal excluída com sucesso!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro: ' . $e->getMessage());
        }
    }

    // Finalizar compras do DOD
    public function finalizarCompras($id)
    {
        $dod = Dod::with('items.compras')->findOrFail($id);
        
        // Verificar se todos os itens foram totalmente comprados
        if (!$dod->items->every(fn($i) => $i->totalmente_comprado)) {
            return back()->withErrors('Nem todos os itens foram totalmente comprados.');
        }

        $dod->status = 'comprado';
        $dod->save();

        ActivityLog::create([
            'loggable_type' => Dod::class,
            'loggable_id' => $dod->id,
            'user_id' => Auth::id(),
            'action' => 'dod_comprado_finalizado',
            'details' => 'Todas as compras do DOD foram finalizadas',
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('dods.show', $dod->id)->with('success', 'Compras finalizadas! DOD marcado como comprado.');
    }
}

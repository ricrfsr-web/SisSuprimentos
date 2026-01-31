<?php

namespace App\Http\Controllers\Dod;

use App\Http\Controllers\Controller;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\ClassificacaoOrcamentaria;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DodAnaliseController extends Controller
{
    /**
     * Exibe formulário de análise do DOD (para Gestor)
     */
    public function edit(Dod $dod)
    {
        $dod->load(['items', 'suprimento']);
        
        // Autorização: Só Gestor/admin pode acessar
        $this->authorize('analyze', $dod);
        
        // Busca lista de supridos e seus suprimentos ativos e em execução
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

    /**
     * Salva a análise, classifica e vincula suprimento
     */
    public function update(Request $request, Dod $dod)
    {
        $this->authorize('analyze', $dod);

        // Validação expandida para permitir edição dos itens
        $acao = $request->input('acao', 'encaminhar');
        $isDraft = $acao === 'rascunho';

        $rules = [
            'suprido_id' => 'nullable|exists:users,id',
            'suprimento_id' => 'nullable|exists:suprimentos,id',
            'itens' => 'required|array',
            'itens.*.descricao' => 'required|string',
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.valor_unitario_estimado' => 'required|numeric|min:0.01',
            // Classificações são opcionais no rascunho
            'itens.*.codigo_contabil' => $isDraft ? 'nullable|string|max:20' : 'required|string|max:20',
            'itens.*.subelemento' => 'nullable|regex:/^[0-9]{2}$/',
            'itens.*.subelemento_descricao' => 'nullable|string|max:255',
            'itens.*.pesquisa_preco_selecionada_id' => 'nullable|exists:pesquisa_precos,id',
            'itens.*.tipo_pdm_pds' => 'nullable|in:PDM,PDS',
            'itens.*.codigo_pdm_pds' => 'nullable|string|max:50',
        ];

        // Se for encaminhar, exige campos de suprimento e validação estrita do subelemento na descrição se preenchido
        if (!$isDraft) {
            $rules['suprido_id'] = 'required|exists:users,id';
            $rules['suprimento_id'] = 'required|exists:suprimentos,id';
            $rules['itens.*.subelemento_descricao'] = 'required_with:itens.*.subelemento|nullable|string|max:255';
            // Validar presença de PDM/PDS ao encaminhar? (opcional por enquanto, mas recomendado)
            // $rules['itens.*.codigo_pdm_pds'] = 'required';
        }

        $request->validate($rules, [
            'itens.*.subelemento_descricao.required_with' => 'A descrição do subelemento é obrigatória quando o subelemento for informado (ao encaminhar).',
            'suprimento_id.required' => 'É necessário selecionar um Suprimento para encaminhar.',
            'itens.*.codigo_contabil.required' => 'A classificação contábil deve ser informada para todos os itens antes de encaminhar.',
        ]);

        try {
            DB::beginTransaction();
            
            // Não permite edição se já incluído em prestação enviada
            $isLocked = \App\Models\PrestacaoContas::whereHas('dods', function($q) use ($dod){
                $q->where('dod_id', $dod->id);
            })->where('status', '!=', 'rascunho')->exists();
            
            if ($isLocked) {
                return back()->withErrors('Este DOD já foi incluído em uma prestação enviada e não pode ser editado.');
            }

            // 1. Suprimento: só obriga quando encaminhar
            $suprimento = null;
            if ($request->filled('suprimento_id')) {
                $suprimento = \App\Models\Suprimento::findOrFail($request->suprimento_id);

                // Segurança: o suprimento deve estar em execução
                if ($suprimento->status !== 'em_execucao') {
                    throw new \Exception('O suprimento selecionado não está em execução e não pode ser vinculado.');
                }

                $dod->suprimento_id = $suprimento->id;
            }

            // Atualiza status apenas quando encaminhar
            if (!$isDraft) {
                $dod->status = 'aguardando_suprido';
            }
            $dod->save();

            // Log de atualização geral (Rascunho ou Encaminhamento)
            $logAction = $isDraft ? 'dod_analise_rascunho_salvo' : 'dod_analise_encaminhado';
            $logDetails = [
                'suprimento_id' => $dod->suprimento_id,
                'status' => $dod->status,
                'modo' => $isDraft ? 'Rascunho' : 'Finalizado'
            ];
            
            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => $logAction,
                'details' => json_encode($logDetails),
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            // 2. Atualização dos itens
            foreach ($request->itens as $itemId => $dados) {
                $item = DodItem::findOrFail($itemId);

                // Captura estado antes da alteração
                $before = $item->only(['descricao', 'quantidade', 'valor_unitario_estimado', 'codigo_contabil', 'subelemento', 'subelemento_descricao', 'tipo_pdm_pds', 'codigo_pdm_pds']);

                // Normaliza e mantém formato com pontos para aderir à lista de seleção
                $codigoNumerico = isset($dados['codigo_contabil']) ? preg_replace('/\D/', '', $dados['codigo_contabil']) : null;
                $codigoContabil = $codigoNumerico ? ClassificacaoOrcamentaria::formatarCodigo($codigoNumerico) : null;

                $updateData = [
                    'descricao' => $dados['descricao'],
                    'quantidade' => $dados['quantidade'],
                    // 'valor_unitario_estimado' => $dados['valor_unitario_estimado'], // Será sobrescrito se houver seleção de preço
                    'codigo_contabil' => $codigoContabil,
                    'subelemento' => $dados['subelemento'] ?? null,
                    'subelemento_descricao' => $dados['subelemento_descricao'] ?? null,
                    'pesquisa_preco_selecionada_id' => $dados['pesquisa_preco_selecionada_id'] ?? null,
                    'tipo_pdm_pds' => $dados['tipo_pdm_pds'] ?? null,
                    'codigo_pdm_pds' => $dados['codigo_pdm_pds'] ?? null,
                ];

                // Se selecionou um preço específico, atualiza o valor estimado com ele
                if (!empty($dados['pesquisa_preco_selecionada_id'])) {
                    $precoSelecionado = \App\Models\PesquisaPreco::find($dados['pesquisa_preco_selecionada_id']);
                    if ($precoSelecionado) {
                        $updateData['valor_unitario_estimado'] = $precoSelecionado->preco_unitario;
                    }
                } else {
                    $updateData['valor_unitario_estimado'] = $dados['valor_unitario_estimado'];
                }
                
                $item->update($updateData);

                // Validar que o subelemento existe no banco (apenas se informado)
                if (!empty($dados['subelemento'])) {
                    $elemento = substr($codigoNumerico, 0, 6); // Pode falhar se codigo_contabil for null
                    
                    if (!$elemento) {
                         // Se tem subelemento mas não tem código contábil, é inconsistente, mas em rascunho aceitamos?
                         // Melhor não validar subelemento rígido em rascunho se não tiver cod contabil
                    } else {
                        $subelementoRegistro = \App\Models\Subelemento::where('elemento', $elemento)
                            ->where('subelemento', $dados['subelemento'])
                            ->first();

                        if (!$subelementoRegistro && !$isDraft) {
                            // Só lança exceção se for ENVIAR. Rascunho aceita "lixo" ou parcial.
                             throw new \Exception("Subelemento {$dados['subelemento']} não cadastrado para o elemento {$elemento}.");
                        }
                        
                        if ($subelementoRegistro) {
                            $item->update(['subelemento_descricao' => $subelementoRegistro->descricao]);
                        }
                    }
                }

                // Estado depois da alteração
                $after = $item->only(['descricao', 'quantidade', 'valor_unitario_estimado', 'codigo_contabil', 'subelemento', 'subelemento_descricao', 'tipo_pdm_pds', 'codigo_pdm_pds']);

                ActivityLog::create([
                    'loggable_type' => DodItem::class,
                    'loggable_id' => $item->id,
                    'user_id' => Auth::id(),
                    'action' => 'dod_item_editado',
                    'details' => json_encode(['before' => $before, 'after' => $after], JSON_UNESCAPED_UNICODE),
                    'setor' => Auth::user()->lotacao ?? null,
                ]);
            }

            ////////////////////////////////////////////////////////////////////////////
            // Verificação de Fracionamento de Despesa
            ////////////////////////////////////////////////////////////////////////////
            $alerts = [];
            $limitDispensa = 57208.33; // Limite Dispensa Inciso II (valor referencial)
            
            // Re-ler itens atualizados para pegar valores e códigos corretos do banco
            $currentItems = $dod->items()->whereNotNull('codigo_pdm_pds')->get();
            $groupedCodes = $currentItems->groupBy('codigo_pdm_pds');
            $currentYear = date('Y');

            foreach ($groupedCodes as $code => $items) {
                if (empty($code)) continue;

                // 1. Total neste DOD
                $totalCurrent = $items->sum(fn($i) => $i->quantidade * $i->valor_unitario_estimado);

                // 2. Total em outros DODs (mesmo ano, status válido - excluindo rascunhos e rejeitados)
                $otherDodsTotal = DodItem::whereHas('dod', function($q) use ($dod, $currentYear) {
                        $q->where('id', '!=', $dod->id)
                          ->whereYear('created_at', $currentYear)
                          ->whereNotIn('status', ['rascunho', 'rejeitado']);
                    })
                    ->where('codigo_pdm_pds', $code)
                    ->selectRaw('COALESCE(SUM(quantidade * valor_unitario_estimado), 0) as total')
                    ->value('total');

                $otherDodsTotal = (float) $otherDodsTotal;

                // 3. Total em Dispensas Externas
                $externalTotal = \App\Models\DispensaExterna::where('codigo_pdm_pds', $code)
                    ->where('ano', $currentYear)
                    ->sum('valor_total');
                
                $totalAcumulado = $totalCurrent + $otherDodsTotal + $externalTotal;

                if ($totalAcumulado > $limitDispensa) {
                    $alerts[] = "ALERTA DE FRACIONAMENTO: O código PDM/PDS '{$code}' acumula R$ " . number_format($totalAcumulado, 2, ',', '.') . " no ano de {$currentYear}, excedendo o limite de dispensa (R$ " . number_format($limitDispensa, 2, ',', '.') . "). Considere alterar a modalidade ou justificar.";
                }
            }

            DB::commit();

            ActivityLog::create([
                'loggable_type' => Dod::class,
                'loggable_id' => $dod->id,
                'user_id' => Auth::id(),
                'action' => $isDraft ? 'dod_analise_rascunho' : 'dod_analisado_vinculado_suprimento',
                'details' => $suprimento
                    ? "Suprimento: {$suprimento->id}; Suprido: " . ($suprimento->user->name ?? $suprimento->user_id)
                    : 'Rascunho salvo sem suprimento vinculado',
                'setor' => Auth::user()->lotacao ?? null,
            ]);

            if ($isDraft) {
                return redirect()->route('dods.index')->with('success', 'Rascunho salvo. Você pode voltar para encaminhar depois.');
            }
            
            // Prepara mensagem final
            $msgType = 'success';
            $msgText = 'DOD analisado, editado e encaminhado.';
            
            if (count($alerts) > 0) {
                $msgType = 'warning'; // Ou usar session flash array específico
                $msgText .= " ATENÇÃO: " . implode(" ", $alerts);
            }

            return redirect()->route('dods.index')->with($msgType, $msgText);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro: ' . $e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers\Dod;

use App\Http\Controllers\Controller;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DodCompraController extends Controller
{
    /**
     * Exibe formulário de registro de compra
     */
    public function edit(Dod $dod)
    {
        $dod->load('items');
        
        // Apenas o Suprido dono do suprimento pode acessar
        $selected = Auth::user()->role;
        if ($dod->suprimento->user_id != Auth::id() && $selected != 'gestor') {
            abort(403, 'Acesso negado. Este suprimento não é seu.');
        }

        return view('dods.compra', compact('dod'));
    }

    /**
     * Salvar compra e ajustar saldo
     */
    public function store(Request $request, Dod $dod)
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
            
            // Segurança
            $selected = Auth::user()->role;
            if (!$dod->suprimento || ($dod->suprimento->user_id != Auth::id() && $selected != 'gestor')) {
                abort(403);
            }

            // Verificar quantidade restante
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

            // Ajuste de saldo
            $natureza = $item->natureza;
            $saldo = \App\Models\Saldo::where('suprimento_id', $dod->suprimento_id)
                                      ->where('natureza_despesa', $natureza)
                                      ->lockForUpdate()
                                      ->first();

            $valorBloqueadoProporcional = ($item->valor_unitario_estimado * $request->quantidade_comprada);
            $valorReal = $request->valor_real;

            $disponivelAtual = $saldo->valor_total - $saldo->valor_bloqueado - $saldo->valor_executado;

            // Se o valor real > bloqueado, precisa ter saldo disponível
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

    /**
     * Atestar uma compra (nota) - ação do demandante
     */
    public function atestar(Request $request, $compraId)
    {
        $compra = \App\Models\Compra::with('dodItem.dod')->findOrFail($compraId);
        $dod = $compra->dodItem->dod;

        // Apenas o demandante original do DOD pode atestar
        $selected = Auth::user()->role;
        if ($dod->user_id != Auth::id() && $selected != 'gestor') {
            abort(403);
        }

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

    /**
     * Atualizar dados da compra (antes do envio da prestação)
     */
    public function update(Request $request, $compraId)
    {
        try {
            DB::beginTransaction();
            
            $compra = \App\Models\Compra::with('dodItem.dod.suprimento')->findOrFail($compraId);
            $item = $compra->dodItem;
            $dod = $item->dod;

            // Somente o dono do suprimento pode editar
            $suprimento = $dod->suprimento;
            $selected = Auth::user()->role;
            if (!$suprimento || ($suprimento->user_id != Auth::id() && $selected != 'gestor')) {
                abort(403);
            }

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

            // Verificar quantidade disponível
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

            // Aplicar novos ajustes
            $valorBloqueadoNovo = ($item->valor_unitario_estimado * $request->quantidade_comprada);
            $valorRealNovo = $request->valor_real;

            $disponivelAtual = $saldo->valor_total - $saldo->valor_bloqueado - $saldo->valor_executado;

            if ($valorRealNovo > $valorBloqueadoNovo) {
                $diferenca = $valorRealNovo - $valorBloqueadoNovo;
                if ($disponivelAtual < $diferenca) {
                    throw new \Exception("Saldo insuficiente para cobrir a diferença de valor.");
                }
            }

            $saldo->valor_bloqueado -= $valorBloqueadoNovo;
            $saldo->valor_executado += $valorRealNovo;
            $saldo->save();

            // Upload do novo arquivo se fornecido
            if ($request->hasFile('nf_arquivo')) {
                if ($compra->nf_arquivo && Storage::disk('public')->exists($compra->nf_arquivo)) {
                    Storage::disk('public')->delete($compra->nf_arquivo);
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
     * Excluir uma compra
     */
    public function destroy($compraId)
    {
        try {
            DB::beginTransaction();
            
            $compra = \App\Models\Compra::with('dodItem.dod.suprimento')->findOrFail($compraId);
            $item = $compra->dodItem;
            $dod = $item->dod;
            
            // Somente o dono do suprimento (ou gestor) pode excluir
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

            $saldo->valor_bloqueado += $valorBloqueadoProporcional;
            $saldo->valor_executado -= $valorReal;
            $saldo->save();

            // Deletar arquivo se existir
            if ($compra->nf_arquivo && Storage::disk('public')->exists($compra->nf_arquivo)) {
                Storage::disk('public')->delete($compra->nf_arquivo);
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

    /**
     * Finalizar compras do DOD
     */
    public function finalizar(Dod $dod)
    {
        $dod->load('items.compras');
        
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

        return redirect()->route('dods.show', $dod)->with('success', 'Compras finalizadas! DOD marcado como comprado.');
    }
}

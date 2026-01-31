<?php

namespace App\Http\Controllers\Dod;

use App\Http\Controllers\Controller;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DodEditController extends Controller
{
    /**
     * Exibe formulário de correção (para Gestor)
     */
    public function editCorrecao(Dod $dod)
    {
        $selected = Auth::user()->role;
        if ($selected != 'gestor') {
            abort(403);
        }
        
        $dod->load('items');
        
        // Busca classificações ativas
        $naturezas = \App\Models\ClassificacaoOrcamentaria::where('ativo', true)
            ->orderBy('elemento')
            ->orderBy('codigo')
            ->get();
            
        return view('dods.correcao', compact('dod', 'naturezas'));
    }

    /**
     * Processa a correção (reenviar ou cancelar)
     */
    public function updateCorrecao(Request $request, Dod $dod)
    {
        $selected = Auth::user()->role;
        if ($selected != 'gestor') {
            abort(403);
        }
        
        $acao = $request->input('acao');

        if ($acao == 'cancelar') {
            $dod->status = 'cancelado';
            $dod->save();
            return redirect()->route('dods.index')->with('success', 'DOD Cancelado definitivamente.');
        }

        // Validação para reenvio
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

        // Verifica se está bloqueado
        $isLocked = \App\Models\PrestacaoContas::whereHas('dods', function($q) use ($dod){
            $q->where('dod_id', $dod->id);
        })->where('status', '!=', 'rascunho')->exists();
        
        if ($isLocked) {
            return back()->withErrors('Este DOD já foi incluído em uma prestação enviada e não pode ser editado.');
        }

        try {
            DB::beginTransaction();

            // Atualiza justificativa e status
            $dod->justificativa = $request->justificativa;
            $dod->status = 'aguardando_suprido';
            $dod->save();

            // Atualiza os itens
            foreach ($request->itens as $itemId => $dados) {
                $item = DodItem::findOrFail($itemId);
                $before = $item->only(['descricao', 'quantidade', 'valor_unitario_estimado', 'codigo_contabil', 'subelemento', 'subelemento_descricao']);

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

                // Validar subelemento
                if (!empty($dados['subelemento'])) {
                    $elemento = substr($codigoContabil, 0, 6);
                    
                    $subelementoRegistro = \App\Models\Subelemento::where('elemento', $elemento)
                        ->where('subelemento', $dados['subelemento'])
                        ->first();
                    
                    if (!$subelementoRegistro) {
                        throw new \Exception("Subelemento {$dados['subelemento']} não cadastrado para o elemento {$elemento}. Cadastre-o no painel de Classificações antes de usar.");
                    }
                    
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

    /**
     * Exibe formulário de edição para o Demandante
     */
    public function edit($id)
    {
        $dod = Dod::with('items')->findOrFail($id);
        $this->authorize('edit', $dod);
        return view('dods.edit', compact('dod'));
    }

    /**
     * Atualiza DOD pelo Demandante (após devolução)
     */
    public function update(Request $request, $id)
    {
        $dod = Dod::with('items')->findOrFail($id);
        $selected = Auth::user()->role;
        
        if (Auth::id() !== $dod->user_id && $selected !== 'gestor') {
            abort(403);
        }
        
        if (!in_array($dod->status, ['retorno_demandante', 'em_analise'])) {
            abort(403);
        }

        $request->validate([
            'objeto' => 'required|string|min:5',
            'justificativa' => 'required|string|min:10',
            'items' => 'required|array|min:1',
            'items.*.descricao' => 'required|string',
            'items.*.quantidade' => 'required|integer|min:1',
            'items.*.valor_unitario' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::beginTransaction();

            $dod->objeto = $request->objeto;
            $dod->justificativa = $request->justificativa;
            $dod->status = 'em_analise';
            $dod->save();

            // Atualiza itens existentes ou cria novos
            foreach ($request->items as $itemId => $it) {
                if (is_numeric($itemId) && isset($it['descricao'])) {
                    $itemModel = DodItem::find($itemId);
                    if ($itemModel) {
                        $itemModel->update([
                            'descricao' => $it['descricao'],
                            'quantidade' => $it['quantidade'],
                            'valor_unitario_estimado' => $it['valor_unitario'],
                        ]);
                    } else {
                        DodItem::create([
                            'dod_id' => $dod->id,
                            'descricao' => $it['descricao'],
                            'quantidade' => $it['quantidade'],
                            'valor_unitario_estimado' => $it['valor_unitario'],
                            'codigo_contabil' => null
                        ]);
                    }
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

            return redirect()->route('dods.index')->with('success', 'DOD atualizado e reenviado para análise.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro: ' . $e->getMessage())->withInput();
        }
    }
}

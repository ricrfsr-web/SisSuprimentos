<?php

namespace App\Http\Controllers\Dod;

use App\Http\Controllers\Controller;
use App\Models\Dod;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DodOrdenadorController extends Controller
{
    /**
     * Exibe formulário de ordenamento para o Ordenador
     */
    public function show(Dod $dod)
    {
        $selected = Auth::user()->role;
        if ($selected != 'ordenador' && $selected != 'gestor') {
            abort(403);
        }
        
        $dod->load(['items', 'user', 'suprimento.user']);
        return view('dods.ordenador', compact('dod'));
    }

    /**
     * Aprova ou rejeita o DOD
     */
    public function store(Request $request, Dod $dod)
    {
        $selected = Auth::user()->role;
        if ($selected != 'ordenador' && $selected != 'gestor') {
            abort(403);
        }

        $dod->load('items');
        $acao = $request->input('acao'); // 'aprovar' ou 'rejeitar'

        try {
            DB::beginTransaction();

            if ($acao == 'aprovar') {
                // Aprova para compra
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
                // Rejeita e estorna saldo
                $request->validate(['motivo_rejeicao' => 'required|min:5']);

                // Estorno do Saldo
                foreach ($dod->items as $item) {
                    $natureza = $item->natureza;
                    $valorBloqueado = $item->quantidade * $item->valor_unitario_estimado;

                    $saldo = \App\Models\Saldo::where('suprimento_id', $dod->suprimento_id)
                                              ->where('natureza_despesa', $natureza)
                                              ->first();
                    
                    // Devolve do bloqueado
                    $saldo->valor_bloqueado -= $valorBloqueado;
                    $saldo->save();
                }

                // Registra motivo e muda status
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
                
                $msg = 'DOD Rejeitado e devolvido para Gestor. Saldo estornado ao Suprido.';
            }

            DB::commit();
            return redirect()->route('dods.index')->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }
}

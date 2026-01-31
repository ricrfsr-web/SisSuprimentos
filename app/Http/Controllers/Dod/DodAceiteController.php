<?php

namespace App\Http\Controllers\Dod;

use App\Http\Controllers\Controller;
use App\Models\Dod;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DodAceiteController extends Controller
{
    /**
     * Exibe formulário de aceite para o Suprido
     */
    public function show(Dod $dod)
    {
        $dod->load('items');
        $this->authorize('acceptPurchase', $dod);

        return view('dods.aceite', compact('dod'));
    }

    /**
     * Realiza o aceite e bloqueio do saldo
     */
    public function store(Request $request, Dod $dod)
    {
        $dod->load(['items', 'suprimento']);
        $this->authorize('acceptPurchase', $dod);

        try {
            DB::beginTransaction();

            // 1. Agrupar totais por Natureza de Despesa
            $totaisPorNatureza = [];
            foreach ($dod->items as $item) {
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
                                          ->lockForUpdate()
                                          ->first();

                if (!$saldo) {
                    throw new \Exception("Não existe saldo cadastrado para a natureza $natureza na sua carteira.");
                }

                // Cálculo do disponível
                $disponivel = $saldo->valor_total - $saldo->valor_bloqueado - $saldo->valor_executado;

                if ($disponivel < $valorNecessario) {
                    throw new \Exception("Saldo Insuficiente na natureza $natureza. Necessário: R$ $valorNecessario. Disponível: R$ $disponivel.");
                }

                // Bloqueia o saldo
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
}

<?php

namespace App\Http\Controllers\Dod;

use App\Http\Controllers\Controller;
use App\Models\Dod;
use App\Models\DodReturn;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DodReturnController extends Controller
{
    /**
     * Gestor devolve DOD para o Demandante
     */
    public function toDemandante(Request $request, Dod $dod)
    {
        $this->authorize('returnToDemandante', $dod);

        $request->validate([
            'observacao' => 'required|string|min:5'
        ]);

        // Registra a devolução
        $fromRole = Auth::user()->role;
        $dodReturn = DodReturn::create([
            'dod_id' => $dod->id,
            'user_id' => Auth::id(),
            'from_role' => $fromRole,
            'to_role' => 'demandante',
            'observacao' => $request->observacao,
        ]);

        // Adiciona observação à justificativa
        $dod->justificativa .= "\n\n[RETORNO GESTOR]: " . $request->observacao;
        $dod->status = 'devolvido'; // Padronizando para 'devolvido' conforme Enum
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

    /**
     * Suprido devolve DOD para o Gestor (antes era "returnToDicom" - DICOM obsoleto)
     */
    public function toGestor(Request $request, Dod $dod)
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
}

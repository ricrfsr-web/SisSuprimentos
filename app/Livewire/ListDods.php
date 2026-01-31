<?php

namespace App\Livewire;

use App\Models\Dod;
use App\Models\Suprimento;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ListDods extends Component
{
    use WithPagination;

    public function render()
    {
        $user = Auth::user();
        $selected = $user->selectedProfile() ?? $user->role;
        
        // Separação de rascunhos: Todos vêem os seus próprios rascunhos
        $rascunhos = Dod::where('user_id', $user->id)
                        ->where('status', 'rascunho')
                        ->orderBy('updated_at', 'desc')
                        ->get();

        // Consulta Principal: Apenas não-rascunhos
        $dodsQuery = Dod::with(['user', 'items', 'suprimento.user', 'suprimento.saldos'])
                        ->where('status', '!=', 'rascunho');

        // Se for Demandante, vê APENAS os seus pedidos
        if ($selected === 'demandante') {
            $dodsQuery->where('user_id', $user->id);
        }
        // Se for Suprido, vê apenas DODs vinculados aos seus suprimentos
        elseif ($selected === 'suprido') {
            $suprimentoIds = Suprimento::where('user_id', $user->id)->pluck('id')->toArray();
            $dodsQuery->whereIn('suprimento_id', $suprimentoIds);
        }
        // Demais perfis (gestor, ordenador, conformidade, admin) vêem todos

        $dods = $dodsQuery->orderBy('id', 'desc')->paginate(10);

        return view('livewire.list-dods', [
            'dods' => $dods,
            'rascunhos' => $rascunhos,
            'current_profile' => $selected,
        ]);
    }

    public function deleteDod($id)
    {
        try {
            $dod = Dod::findOrFail($id);

            // Verify ownership
            if ($dod->user_id !== Auth::id()) {
                session()->flash('error', 'Você não tem permissão para excluir este pedido.');
                return;
            }

            // Verify deleteable status
            if (!in_array($dod->status, ['rascunho', 'novo', 'rejeitado_setor', 'rejeitado_ordenador'])) {
                session()->flash('error', 'Este DOD não pode ser excluído no status atual.');
                return;
            }

            // Excluir itens (DOD items)
            $dod->items()->delete();
            
            // Excluir o DOD
            $dod->delete();

            session()->flash('success', 'Pedido excluído com sucesso.');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao excluir pedido: ' . $e->getMessage());
        }
    }
}
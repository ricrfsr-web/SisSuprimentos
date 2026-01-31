<?php

namespace App\Http\Controllers\NaturezaDespesa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassificacaoOrcamentaria;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class NaturezaDespesaController extends Controller
{
    public function index()
    {
        $selected = Auth::user()->role;
        
        if (!in_array($selected, ['gestor', 'conformidade'])) {
            abort(403, 'Acesso negado.');
        }

        // Busca todas as naturezas agrupadas por elemento
        $naturezas = ClassificacaoOrcamentaria::orderBy('elemento')->orderBy('codigo')->get();
        
        // Busca todos os subelementos agrupados por elemento
        $subelementos = \App\Models\Subelemento::orderBy('elemento')
            ->orderBy('subelemento')
            ->get()
            ->groupBy('elemento');
        
        // Busca histórico de edições
        $historicoNaturezas = ActivityLog::where('loggable_type', ClassificacaoOrcamentaria::class)
            ->with('user')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();
            
        $historicoSubelementos = ActivityLog::where('loggable_type', \App\Models\Subelemento::class)
            ->with('user')
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();
        
        return view('naturezas.index', compact('naturezas', 'subelementos', 'historicoNaturezas', 'historicoSubelementos'));
    }

    public function createNatureza()
    {
        $selected = Auth::user()->role;
        
        if ($selected !== 'gestor') {
            abort(403, 'Apenas gestores podem adicionar classificações.');
        }

        return view('naturezas.create');
    }

    public function store(Request $request)
    {
        $selected = Auth::user()->role;
        
        if ($selected !== 'gestor') {
            abort(403, 'Apenas gestores podem adicionar classificações.');
        }

        $request->validate([
            'codigo' => 'required|string|max:20',
            'descricao' => 'required|string|max:255',
        ]);

        // Remove caracteres não numéricos
        $numeros = preg_replace('/\D/', '', $request->codigo);
        
        // Valida que tem pelo menos 6 dígitos (elemento)
        if (strlen($numeros) < 6) {
            return back()->withErrors(['codigo' => 'O código deve ter pelo menos 6 dígitos (elemento completo).'])->withInput();
        }

        // Formata com pontos
        $codigoFormatado = ClassificacaoOrcamentaria::formatarCodigo($numeros);
        
        // Extrai elemento (6 primeiros)
        $elemento = ClassificacaoOrcamentaria::extrairElemento($numeros);

        // Verifica duplicidade
        if (ClassificacaoOrcamentaria::where('codigo', $codigoFormatado)->exists()) {
            return back()->withErrors(['codigo' => 'Esta classificação já existe.'])->withInput();
        }

        $natureza = ClassificacaoOrcamentaria::create([
            'codigo' => $codigoFormatado,
            'elemento' => $elemento,
            'descricao' => $request->descricao,
            'ativo' => true,
        ]);

        ActivityLog::create([
            'loggable_type' => ClassificacaoOrcamentaria::class,
            'loggable_id' => $natureza->id,
            'user_id' => Auth::id(),
            'action' => 'natureza_criada',
            'details' => "Código: {$codigoFormatado}, Descrição: {$request->descricao}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('naturezas.index')->with('success', 'Classificação adicionada com sucesso.');
    }

    public function edit($id)
    {
        $selected = Auth::user()->role;
        
        if ($selected !== 'gestor') {
            abort(403, 'Apenas gestores podem editar classificações.');
        }

        $natureza = ClassificacaoOrcamentaria::findOrFail($id);
        
        return view('naturezas.edit', compact('natureza'));
    }

    public function update(Request $request, $id)
    {
        $selected = Auth::user()->role;
        
        if ($selected !== 'gestor') {
            abort(403, 'Apenas gestores podem editar classificações.');
        }

        $natureza = ClassificacaoOrcamentaria::findOrFail($id);

        $request->validate([
            'descricao' => 'required|string|max:255',
            'ativo' => 'required|boolean',
        ]);

        $before = "Descrição: {$natureza->descricao}, Ativo: " . ($natureza->ativo ? 'Sim' : 'Não');

        $natureza->update([
            'descricao' => $request->descricao,
            'ativo' => $request->ativo,
        ]);

        $after = "Descrição: {$request->descricao}, Ativo: " . ($request->ativo ? 'Sim' : 'Não');

        ActivityLog::create([
            'loggable_type' => ClassificacaoOrcamentaria::class,
            'loggable_id' => $natureza->id,
            'user_id' => Auth::id(),
            'action' => 'natureza_atualizada',
            'details' => "Antes: {$before} | Depois: {$after}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('naturezas.index')->with('success', 'Classificação atualizada com sucesso.');
    }

    public function destroy($id)
    {
        $selected = Auth::user()->role;
        
        if ($selected !== 'gestor') {
            abort(403, 'Apenas gestores podem excluir classificações.');
        }

        $natureza = ClassificacaoOrcamentaria::findOrFail($id);

        // Verifica se está em uso
        $emUso = \App\Models\Saldo::where('natureza_despesa', $natureza->elemento)->exists();
        
        if ($emUso) {
            return back()->withErrors(['erro' => 'Esta classificação não pode ser excluída pois está em uso.']);
        }

        ActivityLog::create([
            'loggable_type' => ClassificacaoOrcamentaria::class,
            'loggable_id' => $natureza->id,
            'user_id' => Auth::id(),
            'action' => 'natureza_excluida',
            'details' => "Código: {$natureza->codigo}, Descrição: {$natureza->descricao}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        $natureza->delete();

        return redirect()->route('naturezas.index')->with('success', 'Classificação excluída com sucesso.');
    }

    // ========== GESTÃO DE SUBELEMENTOS ==========

    public function storeSubelemento(Request $request)
    {
        $selected = Auth::user()->role;
        
        if (!in_array($selected, ['gestor', 'conformidade'])) {
            abort(403, 'Acesso negado.');
        }

        $request->validate([
            'elemento' => 'required|string|size:6',
            'subelemento' => 'required|regex:/^[0-9]{2}$/',
            'descricao' => 'required|string|max:255',
        ], [
            'elemento.required' => 'O elemento é obrigatório.',
            'elemento.size' => 'O elemento deve ter 6 dígitos.',
            'subelemento.required' => 'O subelemento é obrigatório.',
            'subelemento.regex' => 'O subelemento deve ter 2 dígitos.',
            'descricao.required' => 'A descrição é obrigatória.',
        ]);

        $elemento = preg_replace('/\D/', '', $request->elemento);
        $subelemento = $request->subelemento;

        // Verifica duplicidade
        $existe = \App\Models\Subelemento::where('elemento', $elemento)
            ->where('subelemento', $subelemento)
            ->exists();

        if ($existe) {
            return back()->withErrors(['erro' => 'Este subelemento já existe para o elemento informado.']);
        }

        $registro = \App\Models\Subelemento::create([
            'elemento' => $elemento,
            'subelemento' => $subelemento,
            'descricao' => $request->descricao,
        ]);

        ActivityLog::create([
            'loggable_type' => \App\Models\Subelemento::class,
            'loggable_id' => $registro->id,
            'user_id' => Auth::id(),
            'action' => 'subelemento_criado',
            'details' => "Elemento: {$elemento}, Subelemento: {$subelemento}, Descrição: {$request->descricao}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('naturezas.index')->with('success', 'Subelemento adicionado com sucesso.');
    }

    public function updateSubelemento(Request $request, $id)
    {
        $selected = Auth::user()->role;
        
        if (!in_array($selected, ['gestor', 'conformidade'])) {
            abort(403, 'Acesso negado.');
        }

        $subelemento = \App\Models\Subelemento::findOrFail($id);

        $request->validate([
            'descricao' => 'required|string|max:255',
        ]);

        $before = "Descrição: {$subelemento->descricao}";

        $subelemento->update([
            'descricao' => $request->descricao,
        ]);

        $after = "Descrição: {$request->descricao}";

        ActivityLog::create([
            'loggable_type' => \App\Models\Subelemento::class,
            'loggable_id' => $subelemento->id,
            'user_id' => Auth::id(),
            'action' => 'subelemento_atualizado',
            'details' => "Elemento: {$subelemento->elemento}, Subelemento: {$subelemento->subelemento} | Antes: {$before} | Depois: {$after}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        return redirect()->route('naturezas.index')->with('success', 'Subelemento atualizado com sucesso.');
    }

    public function destroySubelemento($id)
    {
        $selected = Auth::user()->role;
        
        if (!in_array($selected, ['gestor', 'conformidade'])) {
            abort(403, 'Acesso negado.');
        }

        $subelemento = \App\Models\Subelemento::findOrFail($id);

        // Verifica se está em uso (busca por ambos os formatos: com e sem pontos)
        $elemento = $subelemento->elemento;
        $emUso = \App\Models\DodItem::where('subelemento', $subelemento->subelemento)
            ->where(function($q) use ($elemento) {
                // Busca tanto 339030 quanto 3.3.90.30
                $q->where('codigo_contabil', 'like', $elemento . '%')
                  ->orWhere('codigo_contabil', 'like', \App\Models\ClassificacaoOrcamentaria::formatarCodigo($elemento) . '%');
            })
            ->exists();
        
        if ($emUso) {
            return back()->withErrors(['erro' => 'Este subelemento não pode ser excluído pois está em uso em DODs.']);
        }

        ActivityLog::create([
            'loggable_type' => \App\Models\Subelemento::class,
            'loggable_id' => $subelemento->id,
            'user_id' => Auth::id(),
            'action' => 'subelemento_excluido',
            'details' => "Elemento: {$subelemento->elemento}, Subelemento: {$subelemento->subelemento}, Descrição: {$subelemento->descricao}",
            'setor' => Auth::user()->lotacao ?? null,
        ]);

        $subelemento->delete();

        return redirect()->route('naturezas.index')->with('success', 'Subelemento excluído com sucesso.');
    }
}

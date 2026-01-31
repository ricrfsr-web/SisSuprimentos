<?php

namespace App\Http\Controllers;

use App\Models\DispensaExterna;
use App\Models\DodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class FracionamentoController extends Controller
{
    public function index()
    {
        // Buscar todas as dispensas externas
        $dispensas = DispensaExterna::orderByDesc('data_compra')->orderByDesc('created_at')->get();

        // Buscar todos os DODs (exceto rascunho/cancelado), mais recentes primeiro
        $dods = \App\Models\Dod::with(['items'])
            ->whereNotIn('status', ['rascunho', 'cancelado'])
            ->orderByDesc('created_at')
            ->get();

        return view('fracionamento.index', compact('dispensas', 'dods'));
    }

    public function search(Request $request)
    {
        $type = $request->input('type'); // 'PDM' or 'PDS'
        $term = $request->input('term');
        $code = $request->input('code'); // Optional specific code search

        if (!$term && !$code) {
            return response()->json([]);
        }

        $results = [];

        try {
            if ($type === 'PDM') {
                // Busca Materiais (PDM)
                $params = ['pagina' => 1, 'tamanhoPagina' => 50];
                if ($code) {
                    $params['codigoPdm'] = $code;
                } else {
                    $params['descricaoPdm'] = $term;
                }

                $response = Http::timeout(5)->get('https://dadosabertos.compras.gov.br/modulo-material/3_consultarPdmMaterial', $params);
                
                if ($response->successful()) {
                    $data = $response->json();
                    // Normalizar saída
                    foreach ($data['resultado'] ?? [] as $item) {
                        // Check Fractionation status for this code
                        $status = $this->calculateFractionation($type, $item['codigoPdm']);
                        
                        $results[] = [
                            'codigo' => $item['codigoPdm'],
                            'descricao' => $item['nomePdm'],
                            'status_fracionamento' => $status,
                            'tipo' => 'PDM'
                        ];
                    }
                }
            } elseif ($type === 'PDS') {
                // Busca Serviços (Itens de Serviço)
                // Nota: O endpoint de "Classe" (/3_consultarClasseServico) pode ser util tb, mas o usuario pediu por "PDS" que geralmente é associado ao item/catalogo.
                // Mas o CSV sugeriu /6_consultarItemServico
                
                $params = ['pagina' => 1, 'tamanhoPagina' => 50];
                 if ($code) {
                    $params['codigoItemServico'] = $code;
                } else {
                    $params['descricaoItemServico'] = $term; // O parametro correto segundo docs da API geralmente é descricao ou similar
                }

                $response = Http::timeout(5)->get('https://dadosabertos.compras.gov.br/modulo-servico/6_consultarItemServico', $params);

                if ($response->successful()) {
                    $data = $response->json();
                    foreach ($data['resultado'] ?? [] as $item) {
                         $status = $this->calculateFractionation($type, $item['codigoServico']);

                        $results[] = [
                            'codigo' => $item['codigoServico'],
                            'descricao' => $item['nomeServico'],
                            'status_fracionamento' => $status,
                            'tipo' => 'PDS'
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Erro Fracionamento Search: ' . $e->getMessage());
            return response()->json(['error' => 'Erro ao consultar: ' . $e->getMessage()], 500);
        }

        return response()->json($results);
    }

    public function storeDispensa(Request $request)
    {
        $validated = $request->validate([
            'numero_dispensa' => 'required|string',
            'ano' => 'required|integer|min:2000|max:2099',
            'objeto' => 'required|string',
            'valor_total' => 'required|numeric|min:0',
            'fornecedor' => 'required|string',
            'cnpj_fornecedor' => 'nullable|string',
            'data_compra' => 'required|date',
            'tipo_pdm_pds' => 'required|in:PDM,PDS',
            'codigo_pdm_pds' => 'required|string',
        ]);

        DispensaExterna::create($validated);

        return back()->with('success', 'Dispensa externa registrada com sucesso.');
    }

    /**
     * Calcula o status de fracionamento para um dado código
     */
    private function calculateFractionation($type, $code)
    {
        $limitDispensa = 57208.33;
        $currentYear = date('Y');

        // 1. Soma DODs Internos (Status válidos)
        // Otimizado para fazer a soma no banco de dados, evitando hidratar Models e economizando memória/conexão
        $dodsTotal = DodItem::whereHas('dod', function($q) use ($currentYear) {
                $q->whereYear('created_at', $currentYear)
                  ->whereNotIn('status', ['rascunho', 'rejeitado']);
            })
            ->where('tipo_pdm_pds', $type)
            ->where('codigo_pdm_pds', $code)
            ->selectRaw('COALESCE(SUM(quantidade * valor_unitario_estimado), 0) as total')
            ->value('total');

        $dodsTotal = (float) $dodsTotal;

        // 2. Soma Dispensas Externas
        $externalTotal = DispensaExterna::where('tipo_pdm_pds', $type)
            ->where('codigo_pdm_pds', $code)
            ->where('ano', $currentYear)
            ->sum('valor_total');
        
        $externalTotal = (float) $externalTotal;

        $totalUsed = $dodsTotal + $externalTotal;
        $available = $limitDispensa - $totalUsed;

        return [
            'valor_limite' => $limitDispensa,
            'valor_utilizado' => $totalUsed,
            'valor_disponivel' => $available,
            'alert' => $available < 0,
            'dods_total' => $dodsTotal,
            'external_total' => $externalTotal
        ];
    }
}

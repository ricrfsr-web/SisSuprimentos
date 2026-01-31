<?php

namespace App\Http\Controllers\PesquisaPreco;

use App\Http\Controllers\Controller;
use App\Models\Dod;
use App\Models\DodItem;
use App\Models\PesquisaPreco;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PesquisaPrecoController extends Controller
{
    /**
     * Exibe análise comparativa de preços de um DOD
     */
    public function analisarPrecos(Dod $dod)
    {
        $dod->load(['items.pesquisaPrecos', 'user']);
        
        // Calcula análises
        $analise = $this->calcularAnalisePrecos($dod);
        
        return view('dods.analise-precos', compact('dod', 'analise'));
    }

    /**
     * Calcula menor preço global e por fornecedor
     */
    private function calcularAnalisePrecos(Dod $dod)
    {
        $fornecedores = [];
        $itensPorFornecedor = [];
        $custoMinimo = 0;
        $custoMaximo = 0;
        
        // Agrupa preços por fornecedor
        foreach ($dod->items as $item) {
            $precosValidos = $item->pesquisaPrecos->where('preco_unitario', '>', 0);
            
            if ($precosValidos->isNotEmpty()) {
                $minPrice = $precosValidos->min('preco_unitario');
                $maxPrice = $precosValidos->max('preco_unitario');
                $custoMinimo += ($item->quantidade * $minPrice);
                $custoMaximo += ($item->quantidade * $maxPrice);
            }

            foreach ($item->pesquisaPrecos as $preco) {
                $cnpj = $preco->cnpj_fornecedor;
                
                if (!isset($fornecedores[$cnpj])) {
                    $fornecedores[$cnpj] = [
                        'cnpj' => $cnpj,
                        'nome' => $preco->nome_fornecedor,
                        'total' => 0,
                        'itens_vencedores' => 0,
                        'itens_cotados' => [], // Lista de todos os itens cotados por este fornecedor
                    ];
                }
                
                // Soma total por fornecedor
                $fornecedores[$cnpj]['total'] += ($preco->preco_unitario * $item->quantidade);

                // Adiciona aos detalhes de itens deste fornecedor
                $fornecedores[$cnpj]['itens_cotados'][] = [
                    'descricao' => $item->descricao,
                    'quantidade' => $item->quantidade,
                    'preco_unitario' => $preco->preco_unitario,
                    'total_item' => $preco->preco_unitario * $item->quantidade,
                    'data' => $preco->created_at,
                    'vencedor' => ($item->menor_preco == $preco->preco_unitario)
                ];
                
                // Verifica se é o menor preço deste item
                if ($item->menor_preco == $preco->preco_unitario) {
                    $fornecedores[$cnpj]['itens_vencedores']++;
                    
                    if (!isset($itensPorFornecedor[$cnpj])) {
                        $itensPorFornecedor[$cnpj] = [];
                    }
                    $itensPorFornecedor[$cnpj][] = $item;
                }
            }
        }
        
        // Encontra fornecedor com menor preço global
        $menorPrecoGlobal = null;
        $fornecedorMenorGlobal = null;
        
        foreach ($fornecedores as $cnpj => $dados) {
            if ($menorPrecoGlobal === null || $dados['total'] < $menorPrecoGlobal) {
                $menorPrecoGlobal = $dados['total'];
                $fornecedorMenorGlobal = $cnpj;
            }
        }
        
        return [
            'fornecedores' => $fornecedores,
            'itens_por_fornecedor' => $itensPorFornecedor,
            'menor_preco_global' => $menorPrecoGlobal,
            'fornecedor_menor_global' => $fornecedorMenorGlobal,
            'custo_minimo' => $custoMinimo,
            'custo_maximo' => $custoMaximo,
            'custo_limite' => 50000.00,
        ];
    }

    /**
     * Salva orçamentos PDF de um item
     */
    public function uploadOrcamento(Request $request, DodItem $dodItem)
    {
        $request->validate([
            'orcamento' => 'required|file|mimes:pdf|max:5120', // 5MB
        ]);

        // Upload do arquivo
        $path = $request->file('orcamento')->store('orcamentos', 'public');
        
        // Adiciona ao array de orçamentos
        $orcamentos = $dodItem->orcamentos_paths ?? [];
        $orcamentos[] = $path;
        
        $dodItem->update(['orcamentos_paths' => $orcamentos]);
        
        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => Storage::url($path),
        ]);
    }

    /**
     * Remove um orçamento PDF
     */
    public function removerOrcamento(Request $request, DodItem $dodItem)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        $path = $request->path;
        
        // Remove do array
        $orcamentos = $dodItem->orcamentos_paths ?? [];
        $orcamentos = array_filter($orcamentos, fn($o) => $o !== $path);
        
        $dodItem->update(['orcamentos_paths' => array_values($orcamentos)]);
        
        // Remove arquivo físico
        Storage::disk('public')->delete($path);
        
        return response()->json(['success' => true]);
    }

    /**
     * Gera PDF com análise comparativa de preços
     */
    public function gerarPdfAnalise(Dod $dod)
    {
        $dod->load(['items.pesquisaPrecos', 'user']);
        $analise = $this->calcularAnalisePrecos($dod);
        
        $pdf = \PDF::loadView('dods.pdf-analise-precos', compact('dod', 'analise'));
        
        return $pdf->download("analise-precos-dod-{$dod->id}.pdf");
    }
}

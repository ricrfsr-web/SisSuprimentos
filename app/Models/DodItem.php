<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DodItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'dod_id',
        'numero_item', // Sequencial do item no DOD
        'descricao',
        'quantidade',
        'valor_unitario_estimado',
        'codigo_contabil', // Ex: 339030
        'subelemento', // Ex: 01, 24
        'subelemento_descricao', // Ex: Material de expediente
        'justificativa_precos', // Justificativa quando não tiver 3 preços
        'orcamentos_paths', // Array JSON com caminhos dos PDFs
        'pesquisa_preco_selecionada_id',
        'tipo_pdm_pds',
        'codigo_pdm_pds',
        'descricao_pdm_pds',
    ];

    protected $casts = [
        'orcamentos_paths' => 'array',
    ];

    public function dod()
    {
        return $this->belongsTo(Dod::class);
    }
    
    public function compras()
    {
        // Um item do DOD pode ter várias compras (notas fiscais)
        return $this->hasMany(Compra::class, 'dod_item_id');
    }

    /**
     * Relacionamento com pesquisa de preços
     */
    public function pesquisaPrecos()
    {
        return $this->hasMany(PesquisaPreco::class, 'dod_item_id');
    }

    /**
     * Relacionamento com o preço selecionado (vencedor/escolhido)
     */
    public function precoSelecionado()
    {
        return $this->belongsTo(PesquisaPreco::class, 'pesquisa_preco_selecionada_id');
    }

    /**
     * Retorna o menor preço encontrado na pesquisa
     */
    public function getMenorPrecoAttribute()
    {
        return $this->pesquisaPrecos()->min('preco_unitario');
    }

    /**
     * Retorna o fornecedor com menor preço
     */
    public function getFornecedorMenorPrecoAttribute()
    {
        return $this->pesquisaPrecos()
            ->orderBy('preco_unitario', 'asc')
            ->first();
    }

    // Calcula quantidade total comprada
    public function getQuantidadeCompradaAttribute()
    {
        return $this->compras()->sum('quantidade_comprada');
    }

    // Calcula quantidade restante a comprar
    public function getQuantidadeRestanteAttribute()
    {
        return $this->quantidade - $this->quantidade_comprada;
    }

    // Verifica se o item foi totalmente comprado
    public function getTotalmenteCompradoAttribute()
    {
        return $this->quantidade_restante <= 0;
    }

    // Retorna apenas a natureza (primeiros 6 dígitos) para bater com o saldo
    public function getNaturezaAttribute()
    {
        // Remove pontos e pega 6 primeiros dígitos
        // Ex: Se for 3.3.90.30.16, retorna 339030
        $numeros = preg_replace('/\D/', '', $this->codigo_contabil);
        return substr($numeros, 0, 6);
    }
}

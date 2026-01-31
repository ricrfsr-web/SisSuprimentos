<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassificacaoOrcamentaria extends Model
{
    use HasFactory;

    protected $table = 'classificacoes_orcamentarias';

    protected $fillable = [
        'codigo',
        'elemento',
        'descricao',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /**
     * Formata código sem pontos para código com pontos
     * Ex: 339030 -> 3.3.90.30 ou 33903024 -> 3.3.90.30.24
     * Formato: C.C.GG.NN.SS (Categoria.Grupo.Modalidade.Elemento.Subelemento)
     */
    public static function formatarCodigo(?string $codigo): string
    {
        // Retorna vazio se não houver código
        if (empty($codigo)) {
            return '';
        }
        
        // Remove tudo que não é número
        $numeros = preg_replace('/\D/', '', $codigo);
        
        if (strlen($numeros) < 6) {
            return $codigo;
        }

        // Elemento: 3.3.90.30 (6 dígitos)
        $formatado = $numeros[0] . '.' .        // Categoria (1 dígito)
                     $numeros[1] . '.' .        // Grupo (1 dígito)
                     $numeros[2].$numeros[3] . '.' .  // Modalidade (2 dígitos)
                     $numeros[4].$numeros[5];   // Elemento (2 dígitos)
        
        // Subelemento: .24 (2 dígitos opcionais)
        if (strlen($numeros) >= 8) {
            $formatado .= '.' . $numeros[6].$numeros[7];
        }
        
        return $formatado;
    }

    /**
     * Extrai apenas o elemento (6 primeiros dígitos)
     * Ex: 3.3.90.30.24 -> 339030
     */
    public static function extrairElemento(string $codigo): string
    {
        $numeros = preg_replace('/\D/', '', $codigo);
        return substr($numeros, 0, 6);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subelemento extends Model
{
    protected $fillable = [
        'elemento',
        'subelemento',
        'descricao',
    ];

    /**
     * Busca ou cria um subelemento com descrição
     */
    public static function buscarOuCriar(string $elemento, string $subelemento, ?string $descricao = null): ?self
    {
        $elemento = preg_replace('/\D/', '', $elemento);
        $elemento = substr($elemento, 0, 6);
        
        $subelemento = preg_replace('/\D/', '', $subelemento);
        
        if (strlen($subelemento) != 2) {
            return null;
        }

        $registro = self::where('elemento', $elemento)
            ->where('subelemento', $subelemento)
            ->first();

        if (!$registro && $descricao) {
            $registro = self::create([
                'elemento' => $elemento,
                'subelemento' => $subelemento,
                'descricao' => $descricao,
            ]);
        }

        return $registro;
    }

    /**
     * Retorna todos os subelementos de um elemento
     */
    public static function porElemento(string $elemento): \Illuminate\Database\Eloquent\Collection
    {
        $elemento = preg_replace('/\D/', '', $elemento);
        $elemento = substr($elemento, 0, 6);
        
        return self::where('elemento', $elemento)->get();
    }
}

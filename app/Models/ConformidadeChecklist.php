<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConformidadeChecklist extends Model
{
    protected $table = 'conformidade_checklist';

    protected $fillable = [
        'suprimento_id',
        'dods_conferidos',
        'notas_fiscais_conferidas',
        'valores_conferidos',
        'prazos_conferidos',
        'documentacao_completa',
        'classificacao_correta',
        'observacoes_internas',
        'aprovado_por',
        'aprovado_em',
    ];

    protected $casts = [
        'dods_conferidos' => 'boolean',
        'notas_fiscais_conferidas' => 'boolean',
        'valores_conferidos' => 'boolean',
        'prazos_conferidos' => 'boolean',
        'documentacao_completa' => 'boolean',
        'classificacao_correta' => 'boolean',
        'aprovado_em' => 'datetime',
    ];

    public function suprimento()
    {
        return $this->belongsTo(Suprimento::class);
    }

    public function aprovador()
    {
        return $this->belongsTo(User::class, 'aprovado_por');
    }

    // Verificar se todos os itens foram marcados
    public function isCompleto()
    {
        return $this->dods_conferidos &&
               $this->notas_fiscais_conferidas &&
               $this->valores_conferidos &&
               $this->prazos_conferidos &&
               $this->documentacao_completa &&
               $this->classificacao_correta;
    }
}

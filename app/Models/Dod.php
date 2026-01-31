<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DodReturn;
use App\Traits\HashidTrait;

class Dod extends Model
{
    use HasFactory, HashidTrait;

    protected $fillable = [
        'user_id',        // Quem pediu (Demandante)
        'suprimento_id',  // Quem vai pagar (Suprido) - Pode ser null no início
        'status',         // em_analise, aguardando_aceite, aprovado, comprado, cancelado
        'justificativa',
        'objeto',
        'orcamento_pdf',  // PDF do orçamento inicial
        'orcamento_corrigido_pdf', // PDF do orçamento corrigido (após aceite do suprido)
        'numero_sequencial',
        'ano',
    ];

    /**
     * Auto-generated sequence number logic
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Se for rascunho, não gera número sequencial
            if ($model->status === 'rascunho') {
                return;
            }

            if (empty($model->ano)) {
                $model->ano = date('Y');
            }
            
            if (empty($model->numero_sequencial)) {
                $last = static::where('ano', $model->ano)->where('status', '!=', 'rascunho')->max('numero_sequencial');
                $model->numero_sequencial = $last ? $last + 1 : 1;
            }
        });

        static::updating(function ($model) {
            // Se mudou de rascunho para outro status e ainda não tem número
            if ($model->isDirty('status') && $model->getOriginal('status') === 'rascunho' && $model->status !== 'rascunho' && empty($model->numero_sequencial)) {
                if (empty($model->ano)) {
                    $model->ano = date('Y');
                }
                $last = static::where('ano', $model->ano)->where('status', '!=', 'rascunho')->max('numero_sequencial');
                $model->numero_sequencial = $last ? $last + 1 : 1;
                
                // Reseta a data de criação para a data da formalização
                $model->created_at = now();
            }
        });
    }

    public function getIdentificacaoAttribute()
    {
        if ($this->status === 'rascunho') {
            return 'Rascunho #' . $this->id;
        }
        if (!$this->ano || !$this->numero_sequencial) {
            return '#' . str_pad($this->id, 2, '0', STR_PAD_LEFT);
        }
        return str_pad($this->numero_sequencial, 3, '0', STR_PAD_LEFT) . '/' . $this->ano;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function suprimento()
    {
        return $this->belongsTo(Suprimento::class);
    }

    public function items()
    {
        return $this->hasMany(DodItem::class);
    }

    public function returns()
    {
        return $this->hasMany(DodReturn::class);
    }
}

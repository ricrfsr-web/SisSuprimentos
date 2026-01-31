<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HashidTrait;

class Suprimento extends Model
{
    use HasFactory, HashidTrait;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->ano)) {
                $model->ano = date('Y');
            }
            
            if (empty($model->numero_sequencial)) {
                $last = static::where('ano', $model->ano)->max('numero_sequencial');
                $model->numero_sequencial = $last ? $last + 1 : 1;
            }
        });
    }

    public function getIdentificacaoAttribute()
    {
        if (!$this->ano || !$this->numero_sequencial) {
            return '#' . str_pad($this->id, 2, '0', STR_PAD_LEFT);
        }
        return str_pad($this->numero_sequencial, 3, '0', STR_PAD_LEFT) . '/' . $this->ano;
    }

    protected $fillable = [
        'user_id',
        'processo_mae',
        'valor_total',
        'solicitacao_naturezas',
        'data_inicio',
        'data_fim',
        'status',
        'numero_sequencial',
        'ano',
            'proponente_id',
            'proponente_nome',
            'proponente_cpf',
            'proponente_siape',
            'proponente_cargo',
            'proponente_setor',
            'proponente_ramal',
            'suprido_nome',
            'suprido_cpf',
            'suprido_siape',
            'suprido_cargo',
            'suprido_setor',
            'suprido_ramal',
        'prazo_dias',
        'prazo_prestacao',
        'justificativa_prazo',
        'versao_solicitacao',
        'assinado_suprido_em',
        'assinado_proponente_em',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
        'prazo_prestacao' => 'date',
        'solicitacao_naturezas' => 'array',
        'assinado_suprido_em' => 'datetime',
        'assinado_proponente_em' => 'datetime',
        'data_conformidade' => 'datetime',
        'data_julgamento' => 'datetime',
    ];

    // O suprimento pertence a um Usuário (Suprido)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Um suprimento tem vários saldos (um para 339030, outro para 339039, etc)
    public function saldos()
    {
        return $this->hasMany(Saldo::class);
    }

    // DODs que foram vinculados a este suprimento
    public function dods()
    {
        return $this->hasMany(Dod::class);
    }

    // Prestações de contas vinculadas a este suprimento
    public function prestacoesContas()
    {
        return $this->hasMany(PrestacaoContas::class);
    }

    // Verifica se o suprimento está em execução considerando datas e status
    public function isEmExecucao()
    {
        $today = now()->toDateString();
        return $this->status === 'em_execucao'
            && $this->data_inicio 
            && $this->data_fim
            && $this->data_inicio <= $today 
            && $this->data_fim >= $today;
    }

    // Define que o suprimento entrou em fase de prestação de contas (após periodo)
    public function marcarEmPrestacao()
    {
        $this->status = 'prestacao_contas';
        $this->save();
    }

    // Checa datas e marca automaticamente prestacao_contas quando o periodo for findado
    public function checkAndMarkPrestacao()
    {
        $today = now()->toDateString();

        // Se já estiver em prestação ou finalizado, nada a fazer
        if (in_array($this->status, ['prestacao_contas', 'aguardando_julgamento', 'finalizado'])) {
            return false;
        }

        // Se data_fim definida e já passou
        if ($this->data_fim && $this->data_fim < $today) {
            $this->status = 'prestacao_contas';
            $this->save();
            // Registra ActivityLog
            try {
                \App\Models\ActivityLog::create([
                    'loggable_type' => self::class,
                    'loggable_id' => $this->id,
                    'user_id' => $this->user_id,
                    'action' => 'suprimento_em_prestacao',
                    'details' => 'Período de aplicação findado; suprimento marcado para prestação de contas',
                    'setor' => null,
                ]);
            } catch (\Exception $e) {
                // não interrompe o fluxo em caso de falha no log
            }
            return true;
        }

        // Se prazo_prestacao definido e já passou
        if ($this->prazo_prestacao && $this->prazo_prestacao <= $today) {
            $this->status = 'prestacao_contas';
            $this->save();
            try {
                \App\Models\ActivityLog::create([
                    'loggable_type' => self::class,
                    'loggable_id' => $this->id,
                    'user_id' => $this->user_id,
                    'action' => 'suprimento_em_prestacao',
                    'details' => 'Prazo de prestação alcançado; suprimento marcado para prestação de contas',
                    'setor' => null,
                ]);
            } catch (\Exception $e) {}
            return true;
        }

        return false;
    }

    // Novos relacionamentos para o workflow
    public function observacoesConformidade()
    {
        return $this->hasMany(ConformidadeObservacao::class)->orderBy('created_at', 'desc');
    }

    public function checklist()
    {
        return $this->hasOne(ConformidadeChecklist::class);
    }

    public function julgamento()
    {
        return $this->hasOne(Julgamento::class);
    }

    // Métodos auxiliares para workflow
    public function podeEditar()
    {
        return in_array($this->status, ['em_execucao', 'prestacao_contas']);
    }

    public function podeReceberDods()
    {
        return $this->status === 'em_execucao';
    }

    public function iniciarPrestacaoContas()
    {
        $this->status = 'prestacao_contas';
        $this->data_inicio_prestacao = now();
        $this->save();

        // Criar checklist se não existir
        if (!$this->checklist) {
            ConformidadeChecklist::create(['suprimento_id' => $this->id]);
        }
    }

    public function marcarConformidadeAprovada($userId)
    {
        $this->conformidade_aprovada = true;
        $this->status = 'aguardando_julgamento';
        $this->data_conformidade = now();
        $this->save();

        if ($this->checklist) {
            $this->checklist->update([
                'aprovado_por' => $userId,
                'aprovado_em' => now(),
            ]);
        }
    }

    public function finalizar($julgadorId, $decisao, $observacao)
    {
        $this->status = 'finalizado';
        $this->data_julgamento = now();
        $this->save();

        Julgamento::create([
            'suprimento_id' => $this->id,
            'julgador_id' => $julgadorId,
            'decisao' => $decisao,
            'observacao' => $observacao,
        ]);
    }
}

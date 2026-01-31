<?php

namespace App\Enums;

enum ConformidadeStatus: string
{
    case PENDENTE = 'pendente';
    case EM_ANALISE = 'em_analise';
    case CONFORME = 'conforme';
    case NAO_CONFORME = 'nao_conforme';
    case CORRECAO_NECESSARIA = 'correcao_necessaria';
    case FINALIZADO = 'finalizado';

    public function label(): string
    {
        return match($this) {
            self::PENDENTE => 'Pendente',
            self::EM_ANALISE => 'Em Análise',
            self::CONFORME => 'Conforme',
            self::NAO_CONFORME => 'Não Conforme',
            self::CORRECAO_NECESSARIA => 'Correção Necessária',
            self::FINALIZADO => 'Finalizado',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::PENDENTE => 'gray',
            self::EM_ANALISE => 'blue',
            self::CONFORME => 'green',
            self::NAO_CONFORME => 'red',
            self::CORRECAO_NECESSARIA => 'orange',
            self::FINALIZADO => 'purple',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::CONFORME, self::NAO_CONFORME, self::FINALIZADO]);
    }
}

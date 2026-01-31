<?php

namespace App\Enums;

enum SuprimentoStatus: string
{
    case NOVO = 'novo';
    case EM_EXECUCAO = 'em_execucao';
    case PRESTACAO_CONTAS = 'prestacao_contas';
    case AGUARDANDO_JULGAMENTO = 'aguardando_julgamento';
    case FINALIZADO = 'finalizado';

    public function label(): string
    {
        return match($this) {
            self::NOVO => 'Novo',
            self::EM_EXECUCAO => 'Em Execução',
            self::PRESTACAO_CONTAS => 'Prestação de Contas',
            self::AGUARDANDO_JULGAMENTO => 'Aguardando Julgamento',
            self::FINALIZADO => 'Finalizado',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::NOVO => 'gray',
            self::EM_EXECUCAO => 'blue',
            self::PRESTACAO_CONTAS => 'yellow',
            self::AGUARDANDO_JULGAMENTO => 'orange',
            self::FINALIZADO => 'green',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::FINALIZADO]);
    }
}

<?php

namespace App\Enums;

enum DodStatus: string
{
    case RASCUNHO = 'rascunho';
    case EM_ANALISE = 'em_analise';
    case DEVOLVIDO = 'devolvido';
    case AGUARDANDO_ACEITE = 'aguardando_aceite';
    case APROVADO = 'aprovado';
    case COMPRADO = 'comprado';
    case CANCELADO = 'cancelado';

    public function label(): string
    {
        return match($this) {
            self::RASCUNHO => 'Rascunho',
            self::EM_ANALISE => 'Em Análise',
            self::DEVOLVIDO => 'Devolvido',
            self::AGUARDANDO_ACEITE => 'Aguardando Aceite',
            self::APROVADO => 'Aprovado',
            self::COMPRADO => 'Comprado',
            self::CANCELADO => 'Cancelado',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::RASCUNHO => 'gray',
            self::EM_ANALISE => 'blue',
            self::DEVOLVIDO => 'orange',
            self::AGUARDANDO_ACEITE => 'yellow',
            self::APROVADO => 'green',
            self::COMPRADO => 'purple',
            self::CANCELADO => 'red',
        };
    }
            self::CANCELADO => 'red',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::COMPRADO, self::CANCELADO]);
    }

    /**
     * Transições válidas entre status
     */
    public static function validTransitions(self $from): array
    {
        return match($from) {
            self::RASCUNHO => [self::EM_ANALISE, self::CANCELADO],
            self::EM_ANALISE => [self::AGUARDANDO_ACEITE, self::DEVOLVIDO, self::CANCELADO],
            self::DEVOLVIDO => [self::EM_ANALISE, self::CANCELADO],
            self::AGUARDANDO_ACEITE => [self::APROVADO, self::EM_ANALISE, self::CANCELADO],
            self::APROVADO => [self::COMPRADO, self::CANCELADO],
            self::COMPRADO => [],
            self::CANCELADO => [],
        };
    }
}

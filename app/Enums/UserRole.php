<?php

namespace App\Enums;

enum UserRole: string
{
    case DEMANDANTE = 'demandante';
    case SUPRIDO = 'suprido';
    case GESTOR = 'gestor';
    case ORDENADOR = 'ordenador';
    case ADMIN = 'admin';
    case CONFORMIDADE = 'conformidade';

    public function label(): string
    {
        return match($this) {
            self::DEMANDANTE => 'Demandante',
            self::SUPRIDO => 'Suprido',
            self::GESTOR => 'Gestor',
            self::ORDENADOR => 'Ordenador de Despesa',
            self::ADMIN => 'Admin',
            self::CONFORMIDADE => 'Conformidade',
        };
    }

    public function permissions(): array
    {
        return match($this) {
            self::DEMANDANTE => ['create_dod', 'view_own_dod', 'atestar_compra'],
            self::SUPRIDO => ['view_dod', 'aceitar_dod', 'executar_compra', 'prestar_contas'],
            self::GESTOR => ['analisar_dod', 'rejeitar_dod', 'aprovar_dod', 'ordenar_pagamento', 'aprovar_prestacao'],
            self::ORDENADOR => ['ordenar_pagamento', 'aprovar_prestacao', 'view_all'],
            self::ADMIN => ['manage_users', 'manage_system', 'view_all'],
            self::CONFORMIDADE => ['analisar_conformidade', 'aprovar_conformidade', 'rejeitar_conformidade'],
        };
    }
}

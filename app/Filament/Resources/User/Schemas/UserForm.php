<?php

namespace App\Filament\Resources\User\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome Completo')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique('users', 'email', ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('password')
                    ->label('Senha')
                    ->password()
                    ->revealable()
                    ->required(fn($get) => $get('id') === null)
                    ->confirmed()
                    ->maxLength(255),
                TextInput::make('password_confirmation')
                    ->label('Confirmar Senha')
                    ->password()
                    ->revealable()
                    ->required(fn($get) => $get('id') === null),
                TextInput::make('lotacao')
                    ->label('Lotação')
                    ->maxLength(255),
                Select::make('role')
                    ->label('Perfil Operacional')
                    ->options([
                        'admin' => 'Administrador (Acesso Filament)',
                        'gestor' => 'Gestor',
                        'suprido' => 'Suprido',
                        'demandante' => 'Demandante',
                        'ordenador' => 'Ordenador',
                        'conformidade' => 'Conformidade',
                        'dicom' => 'DICOM',
                        'user' => 'Usuário Padrão',
                    ])
                    ->default('user')
                    ->required()
                    ->helperText('Apenas "Administrador" pode acessar o painel Filament'),
                TextInput::make('cpf')
                    ->label('CPF')
                    ->maxLength(14),
                TextInput::make('siape')
                    ->label('SIAPE')
                    ->numeric()
                    ->maxLength(20),
                TextInput::make('full_name')
                    ->label('Nome Completo Alternativo')
                    ->maxLength(255),
                TextInput::make('alias')
                    ->label('Apelido/Iniciais')
                    ->maxLength(255),
                TextInput::make('lotacao_local')
                    ->label('Lotação Local')
                    ->maxLength(255),
                TextInput::make('lotacao_macro')
                    ->label('Lotação Macro')
                    ->maxLength(255),
                Toggle::make('active')
                    ->label('Ativo')
                    ->default(true),
            ]);
    }
}

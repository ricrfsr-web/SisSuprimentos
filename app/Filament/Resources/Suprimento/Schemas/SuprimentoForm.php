<?php

namespace App\Filament\Resources\Suprimento\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SuprimentoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'rascunho' => 'Rascunho',
                        'solicitado' => 'Solicitado',
                        'em_execucao' => 'Em Execução',
                        'prestacao_contas' => 'Prestação de Contas',
                        'aguardando_julgamento' => 'Aguardando Julgamento',
                        'finalizado' => 'Finalizado',
                    ])
                    ->required(),
                TextInput::make('proponente_nome')
                    ->label('Nome do Proponente')
                    ->maxLength(255),
                TextInput::make('suprido_nome')
                    ->label('Nome do Suprido')
                    ->maxLength(255),
                TextInput::make('prazo_dias')
                    ->label('Prazo em Dias')
                    ->numeric(),
                Textarea::make('justificativa_prazo')
                    ->label('Justificativa do Prazo')
                    ->maxLength(1000),
            ]);
    }
}

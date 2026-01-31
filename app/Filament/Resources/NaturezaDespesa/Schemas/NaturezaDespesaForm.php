<?php

namespace App\Filament\Resources\NaturezaDespesa\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class NaturezaDespesaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('codigo')
                    ->label('Código (ex: 3.3.90.30)')
                    ->required()
                    ->unique('naturezas_despesa', 'codigo', ignoreRecord: true)
                    ->maxLength(20),
                TextInput::make('descricao')
                    ->label('Descrição')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}

<?php

namespace App\Filament\Resources\Subelemento\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SubelementoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('elemento')
                    ->label('Elemento (ex: 339030)')
                    ->required()
                    ->maxLength(6),
                TextInput::make('subelemento')
                    ->label('Subelemento (ex: 01)')
                    ->required()
                    ->maxLength(2),
                TextInput::make('descricao')
                    ->label('Descrição')
                    ->required()
                    ->maxLength(255),
            ]);
    }
}

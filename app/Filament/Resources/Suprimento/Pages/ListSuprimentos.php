<?php

namespace App\Filament\Resources\Suprimento\Pages;

use App\Filament\Resources\SuprimentoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSuprimentos extends ListRecords
{
    protected static string $resource = SuprimentoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\NaturezaDespesa\Pages;

use App\Filament\Resources\NaturezaDespesaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNaturezaDespesas extends ListRecords
{
    protected static string $resource = NaturezaDespesaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

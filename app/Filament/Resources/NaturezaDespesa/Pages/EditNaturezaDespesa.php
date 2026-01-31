<?php

namespace App\Filament\Resources\NaturezaDespesa\Pages;

use App\Filament\Resources\NaturezaDespesaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNaturezaDespesa extends EditRecord
{
    protected static string $resource = NaturezaDespesaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

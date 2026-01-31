<?php

namespace App\Filament\Resources\Suprimento\Pages;

use App\Filament\Resources\SuprimentoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSuprimento extends EditRecord
{
    protected static string $resource = SuprimentoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

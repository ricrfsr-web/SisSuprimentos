<?php

namespace App\Filament\Resources\Subelemento\Pages;

use App\Filament\Resources\SubelementoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSubelemento extends EditRecord
{
    protected static string $resource = SubelementoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\Subelemento\Pages;

use App\Filament\Resources\SubelementoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubelementos extends ListRecords
{
    protected static string $resource = SubelementoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

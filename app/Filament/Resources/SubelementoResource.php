<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Subelemento\Pages\CreateSubelemento;
use App\Filament\Resources\Subelemento\Pages\EditSubelemento;
use App\Filament\Resources\Subelemento\Pages\ListSubelementos;
use App\Filament\Resources\Subelemento\Schemas\SubelementoForm;
use App\Filament\Resources\Subelemento\Tables\SubelementosTable;
use App\Models\Subelemento;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SubelementoResource extends Resource
{
    protected static ?string $model = Subelemento::class;

    protected static ?string $slug = 'subelementos';

    protected static ?string $navigationLabel = 'Classificação Contábil';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;
    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }
    public static function canCreate(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canDelete($record): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function form(Schema $schema): Schema
    {
        return SubelementoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubelementosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->when(
            auth()->user()?->role !== 'admin',
            fn(Builder $query) => $query->whereRaw('1 = 0')
        );
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubelementos::route('/'),
            'create' => CreateSubelemento::route('/create'),
            'edit' => EditSubelemento::route('/{record}/edit'),
        ];
    }
}

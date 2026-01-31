<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Suprimento\Pages\CreateSuprimento;
use App\Filament\Resources\Suprimento\Pages\EditSuprimento;
use App\Filament\Resources\Suprimento\Pages\ListSuprimentos;
use App\Filament\Resources\Suprimento\Schemas\SuprimentoForm;
use App\Filament\Resources\Suprimento\Tables\SuprimentosTable;
use App\Models\Suprimento;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SuprimentoResource extends Resource
{
    protected static ?string $model = Suprimento::class;

    protected static ?string $slug = 'suprimentos';

    protected static ?string $navigationLabel = 'Suprimentos';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;
    public static function canViewAny(): bool
    {
        return auth()->check();
    }
    public static function canCreate(): bool
    {
        $user = auth()->user();
        return $user?->role === 'admin';
    }

    public static function form(Schema $schema): Schema
    {
        return SuprimentoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SuprimentosTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        if ($user?->role === 'admin') {
            return parent::getEloquentQuery();
        }

        // Bloqueia acesso a dados para quem não deveria estar no painel
        return parent::getEloquentQuery()->whereRaw('1 = 0');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSuprimentos::route('/'),
            'create' => CreateSuprimento::route('/create'),
            'edit' => EditSuprimento::route('/{record}/edit'),
        ];
    }
}

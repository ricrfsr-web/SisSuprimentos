<?php

namespace App\Filament\Resources;

use App\Models\ClassificacaoOrcamentaria;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * DEPRECATED: Use ClassificacaoOrcamentariaResource instead
 * 
 * This class is kept for backward compatibility during refactoring
 */
class NaturezaDespesaResource extends Resource
{
    protected static ?string $model = ClassificacaoOrcamentaria::class;

    protected static ?string $slug = 'classificacoes-orcamentarias';

    protected static ?string $navigationLabel = 'Classificações Orçamentárias';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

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
}

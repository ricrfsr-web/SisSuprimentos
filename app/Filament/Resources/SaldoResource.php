<?php

namespace App\Filament\Resources;

use App\Models\Saldo;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;

class SaldoResource extends Resource
{
    protected static ?string $model = Saldo::class;

    protected static ?string $slug = 'saldos';

    protected static ?string $navigationLabel = 'Saldos Orçamentários';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;
    public static function canViewAny(): bool
    {
        return auth()->check();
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
        return $schema
            ->components([
                Select::make('suprimento_id')
                    ->label('Suprimento')
                    ->relationship('suprimento', 'numero_processo')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('natureza_despesa')
                    ->label('Natureza de Despesa')
                    ->required()
                    ->maxLength(255),

                TextInput::make('valor_total')
                    ->label('Valor Total (R$)')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->step('0.01'),

                TextInput::make('valor_bloqueado')
                    ->label('Valor Bloqueado (R$)')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->step('0.01'),

                TextInput::make('valor_executado')
                    ->label('Valor Executado (R$)')
                    ->numeric()
                    ->default(0)
                    ->minValue(0)
                    ->step('0.01'),

                TextInput::make('numero_empenho')
                    ->label('Número do Empenho')
                    ->maxLength(255),

                DatePicker::make('data_emissao')
                    ->label('Data de Emissão do Empenho'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('suprimento.numero_processo')
                    ->label('Processo')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('natureza_despesa')
                    ->label('Natureza')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('valor_total')
                    ->label('Valor Total')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('valor_bloqueado')
                    ->label('Bloqueado')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('valor_executado')
                    ->label('Executado')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('disponivel')
                    ->label('Disponível')
                    ->getStateUsing(fn($record) => $record->disponivel)
                    ->money('BRL')
                    ->color(fn($state) => $state > 0 ? 'success' : 'danger')
                    ->sortable(),

                TextColumn::make('numero_empenho')
                    ->label('Empenho')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('data_emissao')
                    ->label('Emissão')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('suprimento_id')
                    ->label('Suprimento')
                    ->relationship('suprimento', 'numero_processo'),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        if ($user?->role !== 'admin') {
            return parent::getEloquentQuery()->where('1', '=', '0');
        }

        return parent::getEloquentQuery();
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
            'index' => \App\Filament\Resources\Saldo\Pages\ListSaldos::route('/'),
            'create' => \App\Filament\Resources\Saldo\Pages\CreateSaldo::route('/create'),
            'edit' => \App\Filament\Resources\Saldo\Pages\EditSaldo::route('/{record}/edit'),
        ];
    }
}

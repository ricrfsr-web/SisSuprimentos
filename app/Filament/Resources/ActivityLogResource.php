<?php

namespace App\Filament\Resources;

use App\Models\ActivityLog;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use BackedEnum;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static ?string $slug = 'activity-logs';

    protected static ?string $navigationLabel = 'Logs de Auditoria';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;
    public static function canViewAny(): bool
    {
        return auth()->check();
    }
    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Usuário')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('action')
                    ->label('Ação')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'created' => 'success',
                        'updated' => 'info',
                        'deleted' => 'danger',
                        'viewed' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('loggable_type')
                    ->label('Tipo')
                    ->formatStateUsing(fn($state) => class_basename($state))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('loggable_id')
                    ->label('ID do Registro')
                    ->sortable(),

                TextColumn::make('setor')
                    ->label('Setor')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Data/Hora')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->label('Ação')
                    ->options([
                        'created' => 'Criado',
                        'updated' => 'Atualizado',
                        'deleted' => 'Excluído',
                        'viewed' => 'Visualizado',
                    ]),

                SelectFilter::make('user_id')
                    ->label('Usuário')
                    ->relationship('user', 'name'),

                Filter::make('created_at')
                    ->label('Data')
                    ->form([
                        DatePicker::make('from')
                            ->label('De'),
                        DatePicker::make('until')
                            ->label('Até'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['until'] ?? null, fn($q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->bulkActions([
                //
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
            'index' => \App\Filament\Resources\ActivityLog\Pages\ListActivityLogs::route('/'),
        ];
    }
}

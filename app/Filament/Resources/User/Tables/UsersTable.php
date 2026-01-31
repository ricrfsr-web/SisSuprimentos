<?php

namespace App\Filament\Resources\User\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->label('Perfil')
                    ->badge()
                    ->color(fn($state) => match($state) {
                        'admin' => 'success',
                        'gestor' => 'blue',
                        'suprido' => 'green',
                        'demandante' => 'yellow',
                        'ordenador' => 'purple',
                        'conformidade' => 'orange',
                        'dicom' => 'red',
                        default => 'gray',
                    })
                    ->sortable(),
                IconColumn::make('active')
                    ->label('Ativo')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('lotacao')
                    ->label('Lotação')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Perfil')
                    ->options([
                        'admin' => 'Administrador',
                        'gestor' => 'Gestor',
                        'suprido' => 'Suprido',
                        'demandante' => 'Demandante',
                        'ordenador' => 'Ordenador',
                        'conformidade' => 'Conformidade',
                        'dicom' => 'DICOM',
                        'user' => 'Usuário Padrão',
                    ]),
                SelectFilter::make('active')
                    ->label('Status')
                    ->options([
                        true => 'Ativo',
                        false => 'Inativo',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

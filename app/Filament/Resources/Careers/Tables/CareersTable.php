<?php

namespace App\Filament\Resources\Careers\Tables;

use App\Models\Career;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CareersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['universities', 'creator']))
            ->columns([
                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('universities.name')
                    ->label('Universidades')
                    ->badge()
                    ->searchable(),
                TextColumn::make('area_conocimiento')
                    ->label('Área')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('grado_academico')
                    ->label('Grado')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('creator.name')
                    ->label('Creada por')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Creada el')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->checkIfRecordIsSelectableUsing(fn (Career $record): bool => $record->periods()->doesntExist() && $record->users()->doesntExist() && $record->universities()->doesntExist())
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->authorizeIndividualRecords(),
                ]),
            ]);
    }
}

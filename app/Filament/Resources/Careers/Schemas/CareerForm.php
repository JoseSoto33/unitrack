<?php

namespace App\Filament\Resources\Careers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CareerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('area_conocimiento')
                    ->label('Área de conocimiento')
                    ->maxLength(255),
                TextInput::make('grado_academico')
                    ->label('Grado académico')
                    ->maxLength(255),
                Select::make('universities')
                    ->label('Universidades que la imparten')
                    ->relationship('universities', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload(),
            ]);
    }
}

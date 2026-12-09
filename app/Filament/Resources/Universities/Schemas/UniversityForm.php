<?php

namespace App\Filament\Resources\Universities\Schemas;

use App\Enums\UniversityType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UniversityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),
                TextInput::make('acronym')
                    ->label('Siglas')
                    ->maxLength(255),
                Select::make('type')
                    ->label('Tipo')
                    ->options(UniversityType::class)
                    ->default(UniversityType::Other->value)
                    ->required(),
                TextInput::make('location')
                    ->label('Ubicación')
                    ->maxLength(255),
                TextInput::make('website')
                    ->label('Sitio web')
                    ->url()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Correo electrónico')
                    ->email()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label('Teléfono')
                    ->tel()
                    ->maxLength(255),
            ]);
    }
}

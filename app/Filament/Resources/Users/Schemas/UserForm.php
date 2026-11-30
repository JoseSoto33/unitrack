<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Sex;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255),
                TextInput::make('last_name')
                    ->label('Apellido')
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Correo electrónico')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('national_id')
                    ->label('Cédula')
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->label('Contraseña')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->minLength(8)
                    ->maxLength(255),
                Select::make('role')
                    ->label('Rol')
                    ->options([
                        'admin' => 'Administrador',
                        'student' => 'Estudiante',
                    ])
                    ->in(['admin', 'student'])
                    ->required()
                    ->default('student')
                    ->disabled(fn (?Model $record): bool => $record !== null && $record->is(Filament::auth()->user())),
                Select::make('sex')
                    ->label('Sexo')
                    ->options(Sex::class)
                    ->placeholder('Sin especificar'),
                TextInput::make('bio')
                    ->label('Biografía corta')
                    ->maxLength(500),
            ]);
    }
}

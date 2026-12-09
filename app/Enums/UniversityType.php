<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum UniversityType: string implements HasLabel
{
    case Autonomous = 'autonomous';
    case Experimental = 'experimental';
    case Private = 'private';
    case Polytechnic = 'polytechnic';
    case Technological = 'technological';
    case Institute = 'institute';
    case College = 'college';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::Autonomous => 'Pública Autónoma',
            self::Experimental => 'Pública Experimental',
            self::Private => 'Privada',
            self::Polytechnic => 'Politécnica Territorial',
            self::Technological => 'Instituto Tecnológico',
            self::Institute => 'Instituto Universitario',
            self::College => 'Colegio Universitario',
            self::Other => 'Otro',
        };
    }
}

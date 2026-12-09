<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum CareerModality: string implements HasLabel
{
    case InPerson = 'presencial';
    case SemiPresential = 'semipresencial';
    case Distance = 'a_distancia';

    public function getLabel(): string
    {
        return match ($this) {
            self::InPerson => 'Presencial',
            self::SemiPresential => 'Semipresencial',
            self::Distance => 'A distancia',
        };
    }
}

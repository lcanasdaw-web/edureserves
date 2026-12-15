<?php

namespace App\Enums;

enum Rol: string
{
    case Alumne = 'alumne';
    case Professorat = 'professorat';
    case Coordinacio = 'coordinacio';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Alumne => 'Alumne',
            self::Professorat => 'Professorat',
            self::Coordinacio => 'Coordinació',
        };
    }
}
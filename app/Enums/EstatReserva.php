<?php

namespace App\Enums;

enum EstatReserva: string
{
    case Pendent = 'pendent';
    case Confirmada = 'confirmada';
    case Cancellada = 'cancellada';

    public function etiqueta(): string
    {
        return match ($this) {
            self::Pendent => 'Pendent',
            self::Confirmada => 'Confirmada',
            self::Cancellada => 'Cancel·lada',
        };
    }

    /** Color de l'etiqueta a les vistes */
    public function color(): string
    {
        return match ($this) {
            self::Pendent => 'amber',
            self::Confirmada => 'green',
            self::Cancellada => 'red',
        };
    }

    /** Una reserva activa ocupa l'espai; una de cancel·lada, no. */
    public function ocupaEspai(): bool
    {
        return $this !== self::Cancellada;
    }
}
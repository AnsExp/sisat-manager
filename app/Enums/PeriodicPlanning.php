<?php

namespace App\Enums;

enum PeriodicPlanning: string
{
    case MONTHLY = 'monthly';
    case BIMONTHLY = 'bimonthly';
    case QUARTERLY = 'quaterly';
    case FOUR_MONTHLY = 'four_monthly';
    case SEMIANNUAL = 'semiannual';
    case ANNUAL = 'annual';

    public function label(): string
    {
        return match ($this) {
            self::MONTHLY => 'Mensual',
            self::BIMONTHLY => 'Bimensual',
            self::QUARTERLY => 'Trimensual',
            self::FOUR_MONTHLY => 'Cuatrimensual',
            self::SEMIANNUAL => 'Semestral',
            self::ANNUAL => 'Anual',
            default => 'No definido',
        };
    }
}

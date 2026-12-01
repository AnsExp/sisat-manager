<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada GES en: Registros de exposiciones ocupacionales detectadas, medidas y evaluadas (literal 9.c).
 *
 * Orden: exposición detectada → medida → evaluada → actualizada.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum OccupationalExposureRecordsStep: string implements StepFlow
{
    use StageFlow;

    case DETECTED = 'detected';
    case MEASURED = 'measured';
    case EVALUATED = 'evaluated';
    case UPDATED = 'updated';

    public function label(): string
    {
        return match ($this) {
            self::DETECTED => 'Exposición detectada',
            self::MEASURED => 'Medida',
            self::EVALUATED => 'Evaluada',
            self::UPDATED => 'Actualizada',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::DETECTED => 'Con exposición detectada',
            self::MEASURED => 'Con medición',
            self::EVALUATED => 'Evaluadas',
            self::UPDATED => 'Actualizadas',
        };
    }
}

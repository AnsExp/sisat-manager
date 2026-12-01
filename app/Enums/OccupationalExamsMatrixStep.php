<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de la matriz de exámenes ocupacionales (literal 2.2.a), por área.
 *
 * Orden: exámenes de ingreso → periódicos → de retiro → frecuencia definida.
 */
enum OccupationalExamsMatrixStep: string implements StepFlow
{
    use StageFlow;

    case PRE_EMPLOYMENT_EXAMINATIONS = 'pre_employment_examinations';
    case PRIODIC_EXAMINATIONS = 'periodic_examinations';
    case EXIT_EXAMINATIONS = 'exit_examinations';
    case DEFINIED_FRECUENCY = 'definied_frecuency';

    public function label(): string
    {
        return match ($this) {
            self::PRE_EMPLOYMENT_EXAMINATIONS => 'Exámenes de ingreso',
            self::PRIODIC_EXAMINATIONS => 'Exámenes periódicos',
            self::EXIT_EXAMINATIONS => 'Exámenes de retiro',
            self::DEFINIED_FRECUENCY => 'Frecuencia definida',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::PRE_EMPLOYMENT_EXAMINATIONS => 'Con exámenes de ingreso',
            self::PRIODIC_EXAMINATIONS => 'Con exámenes periódicos',
            self::EXIT_EXAMINATIONS => 'Con exámenes de retiro',
            self::DEFINIED_FRECUENCY => 'Con frecuencia definida',
        };
    }
}

<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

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
            self::PRE_EMPLOYMENT_EXAMINATIONS => 'Examenes de ingreso',
            self::PRIODIC_EXAMINATIONS => 'Examenes periodicos',
            self::EXIT_EXAMINATIONS => 'Examenes de retiro',
            self::DEFINIED_FRECUENCY => 'Frecuencia definida',
            default => 'Sin definir',
        };
    }

    public function first(): StepFlow
    {
        return self::PRE_EMPLOYMENT_EXAMINATIONS;
    }

    public function last(): StepFlow
    {
        return self::DEFINIED_FRECUENCY;
    }

    public function allSteps(): array
    {
        return self::cases();
    }
}

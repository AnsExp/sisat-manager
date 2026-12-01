<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de un agente higiénico (físico, químico o biológico) en la evaluación de
 * higiene del trabajo (literal 2.1.d).
 *
 * Orden: requiere medición → medición vigente → resultado ≤ VLP → seguimiento de medidas.
 */
enum IndustrialHygieneEvaluationStep: string implements StepFlow
{
    use StageFlow;

    case MEASUREMENT_REQUIRED = 'measurement_required';
    case CURRENT_MEASUREMENT = 'current_measurement';
    case RESULT_OEL = 'result_oel';
    case FOLLOW_UP_MEASUREMENTS = 'follow_up_of_measurements';

    public function label(): string
    {
        return match ($this) {
            self::MEASUREMENT_REQUIRED => 'Requiere medición',
            self::CURRENT_MEASUREMENT => 'Medición vigente',
            self::RESULT_OEL => 'Resultado ≤ VLP',
            self::FOLLOW_UP_MEASUREMENTS => 'Seguimiento de medidas',
        };
    }

    /**
     * Nombre para los conteos («3 agentes con medición vigente»).
     */
    public function pluralLabel(): string
    {
        return match ($this) {
            self::MEASUREMENT_REQUIRED => 'Requieren medición',
            self::CURRENT_MEASUREMENT => 'Con medición vigente',
            self::RESULT_OEL => 'Con resultado ≤ VLP',
            self::FOLLOW_UP_MEASUREMENTS => 'Con seguimiento de medidas',
        };
    }
}

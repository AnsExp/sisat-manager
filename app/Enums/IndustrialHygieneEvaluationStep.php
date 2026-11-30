<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;

/**
 * Pasos de un ítem de protección (EPP o protección colectiva) en la evaluación de
 * su eficacia (literal 2.1.b).
 *
 * Orden: requerido en la matriz → eficacia evaluada → entregado a expuestos → vigente.
 * Un paso solo puede marcarse si el anterior está marcado, y un ítem cuenta como
 * evaluado y vigente (indicador 2.1.b.1) cuando alcanza el último paso.
 */
enum IndustrialHygieneEvaluationStep: string
{
    use StageFlow;

    case MEASUREMENT_REQUIRED = 'measurement_required';
    case CURRENT_MEASUREMENT = 'current_measurement';
    case RESULT_OEL = 'result_oel';
    case FOLLOW_UP_MEASUREMENTS = 'follow_up_of_measurements';

    public function label(): string
    {
        return match ($this) {
            self::MEASUREMENT_REQUIRED => 'Requiere medicion',
            self::CURRENT_MEASUREMENT => 'Medicion vigente',
            self::RESULT_OEL => 'Resultado <= VLP',
            self::FOLLOW_UP_MEASUREMENTS => 'Segimiento de medidas',
        };
    }

    /**
     * Nombre para los conteos («3 ítems con eficacia evaluada»).
     */
    public function pluralLabel(): string
    {
        return match ($this) {
            self::MEASUREMENT_REQUIRED => 'Requeridos en matriz',
            self::CURRENT_MEASUREMENT => 'Con eficacia evaluada',
            self::RESULT_OEL => 'Entregados a expuestos',
            self::FOLLOW_UP_MEASUREMENTS => 'Vigentes',
        };
    }
}

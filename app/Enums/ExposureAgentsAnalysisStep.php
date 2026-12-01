<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada GES en: Análisis de los agentes de exposición (literal 2.3.c).
 *
 * Orden: vía de entrada → tipo de exposición → vlp → efectos adversos.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum ExposureAgentsAnalysisStep: string implements StepFlow
{
    use StageFlow;

    case ENTRY_ROUTE = 'entry_route';
    case EXPOSURE_TYPE = 'exposure_type';
    case OEL = 'oel';
    case ADVERSE_EFFECTS = 'adverse_effects';

    public function label(): string
    {
        return match ($this) {
            self::ENTRY_ROUTE => 'Vía de entrada',
            self::EXPOSURE_TYPE => 'Tipo de exposición',
            self::OEL => 'VLP',
            self::ADVERSE_EFFECTS => 'Efectos adversos',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::ENTRY_ROUTE => 'Con vía de entrada',
            self::EXPOSURE_TYPE => 'Con tipo de exposición',
            self::OEL => 'Con VLP',
            self::ADVERSE_EFFECTS => 'Con efectos adversos',
        };
    }
}

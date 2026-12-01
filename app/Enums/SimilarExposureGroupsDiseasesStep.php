<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada GES en: GES expuestos a agentes etiológicos de enfermedades profesionales (literal 7.a).
 *
 * Orden: agente etiológico → enfermedad oit asociada → expuestos documentados → validado.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum SimilarExposureGroupsDiseasesStep: string implements StepFlow
{
    use StageFlow;

    case ETIOLOGICAL_AGENT = 'etiological_agent';
    case ILO_DISEASE = 'ilo_disease';
    case EXPOSED_DOCUMENTED = 'exposed_documented';
    case VALIDATED = 'validated';

    public function label(): string
    {
        return match ($this) {
            self::ETIOLOGICAL_AGENT => 'Agente etiológico',
            self::ILO_DISEASE => 'Enfermedad OIT asociada',
            self::EXPOSED_DOCUMENTED => 'Expuestos documentados',
            self::VALIDATED => 'Validado',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::ETIOLOGICAL_AGENT => 'Con agente etiológico',
            self::ILO_DISEASE => 'Con enfermedad OIT asociada',
            self::EXPOSED_DOCUMENTED => 'Con expuestos documentados',
            self::VALIDATED => 'Validados',
        };
    }
}

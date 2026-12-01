<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada riesgo significativo en: Planes de seguridad de acuerdo con los riesgos identificados (literal 4.b).
 *
 * Orden: plan / procedimiento → permiso de trabajo → socializado → vigente.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum SafetyPlansStep: string implements StepFlow
{
    use StageFlow;

    case PLAN = 'plan';
    case WORK_PERMIT = 'work_permit';
    case SOCIALIZED = 'socialized';
    case CURRENT = 'current';

    public function label(): string
    {
        return match ($this) {
            self::PLAN => 'Plan / procedimiento',
            self::WORK_PERMIT => 'Permiso de trabajo',
            self::SOCIALIZED => 'Socializado',
            self::CURRENT => 'Vigente',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::PLAN => 'Con plan / procedimiento',
            self::WORK_PERMIT => 'Con permiso de trabajo',
            self::SOCIALIZED => 'Socializados',
            self::CURRENT => 'Vigentes',
        };
    }
}

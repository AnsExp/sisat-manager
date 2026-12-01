<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada documento en: Políticas, programas y lineamientos de salud en el trabajo (literal 9.a).
 *
 * Orden: elaborado → aprobado → socializado → vigente.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum OccupationalHealthPoliciesRecordsStep: string implements StepFlow
{
    use StageFlow;

    case DRAFTED = 'drafted';
    case APPROVED = 'approved';
    case SOCIALIZED = 'socialized';
    case CURRENT = 'current';

    public function label(): string
    {
        return match ($this) {
            self::DRAFTED => 'Elaborado',
            self::APPROVED => 'Aprobado',
            self::SOCIALIZED => 'Socializado',
            self::CURRENT => 'Vigente',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::DRAFTED => 'Elaborados',
            self::APPROVED => 'Aprobados',
            self::SOCIALIZED => 'Socializados',
            self::CURRENT => 'Vigentes',
        };
    }
}

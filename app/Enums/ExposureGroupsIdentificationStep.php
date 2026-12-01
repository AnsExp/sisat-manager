<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada GES en: Identificación de grupos de exposición similar (GES) (literal 2.3.b).
 *
 * Orden: puestos definidos → agentes definidos → trabajadores asignados → validado por monitor sht.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum ExposureGroupsIdentificationStep: string implements StepFlow
{
    use StageFlow;

    case POSITIONS_DEFINED = 'positions_defined';
    case AGENTS_DEFINED = 'agents_defined';
    case WORKERS_ASSIGNED = 'workers_assigned';
    case VALIDATED = 'validated';

    public function label(): string
    {
        return match ($this) {
            self::POSITIONS_DEFINED => 'Puestos definidos',
            self::AGENTS_DEFINED => 'Agentes definidos',
            self::WORKERS_ASSIGNED => 'Trabajadores asignados',
            self::VALIDATED => 'Validado por monitor SHT',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::POSITIONS_DEFINED => 'Con puestos definidos',
            self::AGENTS_DEFINED => 'Con agentes definidos',
            self::WORKERS_ASSIGNED => 'Con trabajadores asignados',
            self::VALIDATED => 'Validados por monitor SHT',
        };
    }
}

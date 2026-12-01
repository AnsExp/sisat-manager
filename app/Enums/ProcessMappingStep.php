<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada proceso en: Mapeo de procesos y métodos de trabajo (literal 1.a).
 *
 * Orden: mapa de proceso → procedimiento → aprobado → vigente.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum ProcessMappingStep: string implements StepFlow
{
    use StageFlow;

    case MAP = 'map';
    case PROCEDURE = 'procedure';
    case APPROVED = 'approved';
    case CURRENT = 'current';

    public function label(): string
    {
        return match ($this) {
            self::MAP => 'Mapa de proceso',
            self::PROCEDURE => 'Procedimiento',
            self::APPROVED => 'Aprobado',
            self::CURRENT => 'Vigente',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::MAP => 'Con mapa de proceso',
            self::PROCEDURE => 'Con procedimiento',
            self::APPROVED => 'Aprobados',
            self::CURRENT => 'Vigentes',
        };
    }
}

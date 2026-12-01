<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada centro o área en: Planes de emergencia y contingencia (literal 6.b).
 *
 * Orden: plan elaborado → rutas y señalética → aprobado → vigente.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum EmergencyContingencyPlansStep: string implements StepFlow
{
    use StageFlow;

    case DRAFTED = 'drafted';
    case ROUTES_SIGNAGE = 'routes_signage';
    case APPROVED = 'approved';
    case CURRENT = 'current';

    public function label(): string
    {
        return match ($this) {
            self::DRAFTED => 'Plan elaborado',
            self::ROUTES_SIGNAGE => 'Rutas y señalética',
            self::APPROVED => 'Aprobado',
            self::CURRENT => 'Vigente',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::DRAFTED => 'Con plan elaborado',
            self::ROUTES_SIGNAGE => 'Con rutas y señalética',
            self::APPROVED => 'Aprobados',
            self::CURRENT => 'Vigentes',
        };
    }
}

<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada atención en: Registros de atenciones de salud (muestra) (literal 9.b).
 *
 * Orden: datos del trabajador → motivo y diagnóstico cie-10 → conducta → firma del profesional.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum HealthCareRecordsStep: string implements StepFlow
{
    use StageFlow;

    case WORKER_DATA = 'worker_data';
    case DIAGNOSIS = 'diagnosis';
    case CONDUCT = 'conduct';
    case SIGNED = 'signed';

    public function label(): string
    {
        return match ($this) {
            self::WORKER_DATA => 'Datos del trabajador',
            self::DIAGNOSIS => 'Motivo y diagnóstico CIE-10',
            self::CONDUCT => 'Conducta',
            self::SIGNED => 'Firma del profesional',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::WORKER_DATA => 'Con datos del trabajador',
            self::DIAGNOSIS => 'Con diagnóstico CIE-10',
            self::CONDUCT => 'Con conducta',
            self::SIGNED => 'Firmadas por el profesional',
        };
    }
}

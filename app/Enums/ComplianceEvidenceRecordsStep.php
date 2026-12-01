<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada requisito en: Evidencia del cumplimiento de políticas, programas y lineamientos (literal 9.g).
 *
 * Orden: evidencia cargada → vigente → firmada → revisada.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum ComplianceEvidenceRecordsStep: string implements StepFlow
{
    use StageFlow;

    case EVIDENCE_UPLOADED = 'evidence_uploaded';
    case CURRENT = 'current';
    case SIGNED = 'signed';
    case REVIEWED = 'reviewed';

    public function label(): string
    {
        return match ($this) {
            self::EVIDENCE_UPLOADED => 'Evidencia cargada',
            self::CURRENT => 'Vigente',
            self::SIGNED => 'Firmada',
            self::REVIEWED => 'Revisada',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::EVIDENCE_UPLOADED => 'Con evidencia cargada',
            self::CURRENT => 'Vigentes',
            self::SIGNED => 'Firmadas',
            self::REVIEWED => 'Revisadas',
        };
    }
}

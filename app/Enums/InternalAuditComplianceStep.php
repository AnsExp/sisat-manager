<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada componente en: Auditoría interna del cumplimiento de los SISAT (literal 10.e).
 *
 * Orden: literales verificados → evidencia revisada → cumple → hallazgo cerrado.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum InternalAuditComplianceStep: string implements StepFlow
{
    use StageFlow;

    case LITERALS_VERIFIED = 'literals_verified';
    case EVIDENCE_REVIEWED = 'evidence_reviewed';
    case COMPLIANT = 'compliant';
    case FINDING_CLOSED = 'finding_closed';

    public function label(): string
    {
        return match ($this) {
            self::LITERALS_VERIFIED => 'Literales verificados',
            self::EVIDENCE_REVIEWED => 'Evidencia revisada',
            self::COMPLIANT => 'Cumple',
            self::FINDING_CLOSED => 'Hallazgo cerrado',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::LITERALS_VERIFIED => 'Con literales verificados',
            self::EVIDENCE_REVIEWED => 'Con evidencia revisada',
            self::COMPLIANT => 'Cumplen',
            self::FINDING_CLOSED => 'Con hallazgos cerrados',
        };
    }
}

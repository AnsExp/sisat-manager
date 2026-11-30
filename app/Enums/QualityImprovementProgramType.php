<?php

namespace App\Enums;

enum QualityImprovementProgramType: string
{
    case AUDIT_FINDIG = 'audit_finding';
    case INDICATOR_BELLOW_TARGET = 'indicator_bellow_target';
    case SUGGESTION_EMPLOYEES = 'suggestion_employees';

    public function label(): string
    {
        return match ($this) {
            self::AUDIT_FINDIG => 'Hallazgo con auditoria',
            self::INDICATOR_BELLOW_TARGET => 'Indicador bajo meta',
            self::SUGGESTION_EMPLOYEES => 'Sugerencia de trabajadores',
            default => 'Sin definir',
        };
    }
}

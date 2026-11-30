<?php

namespace App\Enums;

enum AccidentInvestigationProcedureType: string
{
    case ACCIDENT_WITH_DAMAGE = 'registered';
    case ACCIDENT_WITHOUT_DAMAGE = 'social_security';
    case INCIDENT = 'investigated';

    public function label(): string
    {
        return match ($this) {
            self::ACCIDENT_WITH_DAMAGE => 'Accidente con baja',
            self::ACCIDENT_WITHOUT_DAMAGE => 'Accidente sin baja',
            self::INCIDENT => 'Incidente',
            default => 'Sin definir',
        };
    }
}

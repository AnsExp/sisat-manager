<?php

namespace App\Enums;

enum RiskLevel: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public function label()
    {
        return match ($this) {
            RiskLevel::LOW => 'Bajo',
            RiskLevel::MEDIUM => 'Medio',
            RiskLevel::HIGH => 'Alto',
            default => 'No especificado',
        };
    }

    /**
     * Flux badge color for this level.
     */
    public function color(): string
    {
        return match ($this) {
            RiskLevel::LOW => 'green',
            RiskLevel::MEDIUM => 'amber',
            RiskLevel::HIGH => 'red',
        };
    }
}

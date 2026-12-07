<?php

namespace App\Enums;

enum ComplianceStatus: string
{
    case OPTIMAL = 'optimal';
    case IN_PROGRESS = 'in_progress';
    case LOW = 'low';

    public static function fromProgress(float $progress): self
    {
        return match (true) {
            $progress >= 80 => self::OPTIMAL,
            $progress >= 50 => self::IN_PROGRESS,
            default => self::LOW,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::OPTIMAL => 'Óptimo',
            self::IN_PROGRESS => 'En progreso',
            self::LOW => 'Bajo',
        };
    }

    /**
     * Flux color for badges and <x-progress-ring>.
     */
    public function color(): string
    {
        return match ($this) {
            self::OPTIMAL => 'emerald',
            self::IN_PROGRESS => 'amber',
            self::LOW => 'rose',
        };
    }
}

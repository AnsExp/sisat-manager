<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

enum QualityImprovementProgramStep: string implements StepFlow
{
    use StageFlow;

    case IDENTIFIED = 'identified';
    case PLANNED = 'planned';
    case EXECUTED = 'executed';
    case EFFECTIVENESS_VERIFIED = 'effectiveness_verified';

    public function label(): string
    {
        return match ($this) {
            self::IDENTIFIED => 'Identificada',
            self::PLANNED => 'Planificada',
            self::EXECUTED => 'Ejecutada',
            self::EFFECTIVENESS_VERIFIED => 'Eficacia verificada',
            default => 'Sin definir',
        };
    }

    /**
     * Nombre en plural para los conteos («3 registrados»).
     */
    public function pluralLabel(): string
    {
        return match ($this) {
            self::IDENTIFIED => 'Identificadas',
            self::PLANNED => 'Planeadas',
            self::EXECUTED => 'Ejecutadas',
            self::EFFECTIVENESS_VERIFIED => 'Verificadas',
            default => 'Sin definir',
        };
    }

    /**
     * Texto de ayuda para el detalle que se escribe al llegar a esta etapa.
     */
    public function detailHint(): string
    {
        return match ($this) {
            self::IDENTIFIED => 'Descripción del suceso',
            self::PLANNED => 'Clasificación del caso (tipo de accidente o enfermedad de la lista OIT)',
            self::EXECUTED => 'Causas, puestos afectados y recomendaciones',
            default => 'Sin definir',
        };
    }
}

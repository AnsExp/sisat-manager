<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

enum AccidentInvestigationProcedureStep: string implements StepFlow
{
    use StageFlow;

    case REGISTERED = 'registered';
    case SOCIAL_SECURITY = 'social_security';
    case INVESTIGATED = 'investigated';
    case CLOSED_ACTIONS = 'closed_actions';

    public function label(): string
    {
        return match ($this) {
            self::REGISTERED => 'Registrado',
            self::SOCIAL_SECURITY => 'Aviso a seguridad social',
            self::INVESTIGATED => 'Investigado',
            self::CLOSED_ACTIONS => 'Acciones cerradas',
            default => 'Sin definir',
        };
    }

    /**
     * Nombre en plural para los conteos («3 registrados»).
     */
    public function pluralLabel(): string
    {
        return match ($this) {
            self::REGISTERED => 'Registrados',
            self::SOCIAL_SECURITY => 'Clasificados',
            self::INVESTIGATED => 'Analizados',
            default => 'Sin definir',
        };
    }

    /**
     * Texto de ayuda para el detalle que se escribe al llegar a esta etapa.
     */
    public function detailHint(): string
    {
        return match ($this) {
            self::REGISTERED => 'Descripción del suceso',
            self::SOCIAL_SECURITY => 'Clasificación del caso (tipo de accidente o enfermedad de la lista OIT)',
            self::INVESTIGATED => 'Causas, puestos afectados y recomendaciones',
            default => 'Sin definir',
        };
    }
}

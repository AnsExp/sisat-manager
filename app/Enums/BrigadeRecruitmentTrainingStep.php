<?php

namespace App\Enums;

use App\Enums\Concerns\StageFlow;
use App\Enums\Concerns\StepFlow;

/**
 * Pasos de cada brigada en: Reclutamiento, conformación y entrenamiento de brigadistas (literal 6.e).
 *
 * Orden: conformada → completa → entrenada → evaluación médica y psicológica.
 * Pasos de prueba tomados de la maqueta (references/activities); ajústalos a la normativa.
 */
enum BrigadeRecruitmentTrainingStep: string implements StepFlow
{
    use StageFlow;

    case FORMED = 'formed';
    case COMPLETE = 'complete';
    case TRAINED = 'trained';
    case EVALUATED = 'evaluated';

    public function label(): string
    {
        return match ($this) {
            self::FORMED => 'Conformada',
            self::COMPLETE => 'Completa',
            self::TRAINED => 'Entrenada',
            self::EVALUATED => 'Evaluación médica y psicológica',
        };
    }

    public function pluralLabel(): string
    {
        return match ($this) {
            self::FORMED => 'Conformadas',
            self::COMPLETE => 'Completas',
            self::TRAINED => 'Entrenadas',
            self::EVALUATED => 'Con evaluación médica y psicológica',
        };
    }
}

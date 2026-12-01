<?php

namespace App\Enums\Concerns;

/**
 * Contrato de los enums de pasos/etapas. El trait StageFlow implementa todo
 * excepto label() y pluralLabel(), que cada enum define con sus textos.
 *
 * Lo usan los componentes genéricos de pasos (items-step.*), que reciben la
 * clase del enum y no necesitan saber de qué actividad se trata.
 *
 * @property string $value
 */
interface StepFlow extends \BackedEnum
{
    /**
     * Nombre del paso («Riesgos evaluados»).
     */
    public function label(): string;

    /**
     * Nombre para los conteos («Con riesgos evaluados»).
     */
    public function pluralLabel(): string;

    public function first(): self;

    public function last(): self;

    public function next(): ?self;

    public function previous(): ?self;

    public function isFirst(): bool;

    public function isLast(): bool;

    public function position(): int;

    public function hasReached(StepFlow $stage): bool;
}

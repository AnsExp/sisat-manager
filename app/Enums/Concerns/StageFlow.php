<?php

namespace App\Enums\Concerns;

/**
 * Flujo lineal de etapas para enums de estado. Implementa StepFlow salvo label()
 * y pluralLabel(); el enum que lo usa debe declarar `implements StepFlow`.
 *
 * El orden en que se declaran los casos del enum es el orden del flujo.
 * Cada registro guarda su etapa actual en results.status y los datos de cada
 * etapa alcanzada en results.stages.{etapa}.
 */
trait StageFlow
{
    public function first(): self
    {
        return self::cases()[0];
    }

    public function last(): self
    {
        $cases = self::cases();

        return end($cases);
    }

    /**
     * Etapa siguiente, o null si esta es la última.
     */
    public function next(): ?self
    {
        return self::cases()[$this->position() + 1] ?? null;
    }

    /**
     * Etapa anterior, o null si esta es la primera.
     */
    public function previous(): ?self
    {
        return self::cases()[$this->position() - 1] ?? null;
    }

    public function isFirst(): bool
    {
        return $this->position() === 0;
    }

    public function isLast(): bool
    {
        return $this->next() === null;
    }

    /**
     * Indica si un registro en esta etapa ya pasó por $stage.
     * Ejemplo: un caso analizado alcanzó también registrado y clasificado.
     */
    public function hasReached(StepFlow $stage): bool
    {
        return $this->position() >= $stage->position();
    }

    public function position(): int
    {
        return array_search($this, self::cases(), true);
    }
}

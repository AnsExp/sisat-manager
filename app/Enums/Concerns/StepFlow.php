<?php

namespace App\Enums\Concerns;

/**
 * @property string $value
 */
interface StepFlow
{
    public function label(): string;

    public function first(): self;

    public function last(): self;

    public function next(): ?self;

    public function previous(): ?self;

    public function isFirst(): bool;

    public function isLast(): bool;

    public function position(): int;

    public function hasReached(StepFlow $stage): bool;
}

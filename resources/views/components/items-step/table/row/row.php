<?php

use App\Enums\Concerns\StepFlow;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public string $display;

    #[Locked]
    public int|string $itemId;

    /**
     * @var array<StepFlow>
     */
    #[Locked]
    public array $steps = [];

    public array $checks = [];

    public function mount(): void
    {
        foreach ($this->steps as $step) {
            $this->checks[$step->value] = false;
        }
    }

    public function updatedChecks(bool $value, string $key): void
    {
        $step = $this->stepFor($key);

        if ($step === null) {
            unset($this->checks[$key]);

            return;
        }

        if (! $this->canToggle($step)) {
            $this->checks[$key] = ! $value;

            return;
        }

        if ($value) {
            $this->dispatch('items-step-checked', itemId: $this->itemId, step: $step->value);
        }
    }

    public function canToggle(StepFlow $step): bool
    {
        $previous = $step->previous();
        $next = $step->next();

        return ($previous === null || ($this->checks[$previous->value] ?? false))
            && ($next === null || ! ($this->checks[$next->value] ?? false));
    }

    private function stepFor(string $key): ?StepFlow
    {
        foreach ($this->steps as $step) {
            if ($step->value === $key) {
                return $step;
            }
        }

        return null;
    }
};

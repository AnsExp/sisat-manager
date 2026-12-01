<?php

use App\Enums\Concerns\StepFlow;
use App\Models\SisatResult;
use App\Support\StepChecklist;
use Carbon\CarbonInterface;
use Flux\Flux;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Fila genérica de un tablero de pasos: un ítem (su registro) y una casilla por
 * paso del enum. Sirve igual para ítems ingresados en el módulo (EPP, agentes…)
 * que para ítems de otro módulo (puestos, áreas…): la página le pasa el registro.
 *
 * Cada cambio se guarda en el registro (ver StepChecklist) y emite
 * `items-step-updated` para que la página recalcule sus totales.
 */
new class extends Component
{
    public SisatResult $record;

    /** @var class-string<StepFlow> */
    #[Locked]
    public string $steps;

    #[Locked]
    public string $display = '';

    /** Muestra el botón para eliminar el ítem (solo ítems ingresados en el módulo). */
    #[Locked]
    public bool $removable = false;

    /** @var array<string, bool> Casillas marcadas, por valor del paso. */
    public array $checks = [];

    public function mount(SisatResult $record, string $steps, string $display = '', bool $removable = false): void
    {
        StepChecklist::assertSteps($steps);

        $this->record = $record;
        $this->steps = $steps;
        $this->display = $display;
        $this->removable = $removable;

        $this->syncChecks();
    }

    /**
     * Livewire lo llama al cambiar una casilla (wire:model.live="checks.{paso}").
     */
    public function updatedChecks(bool $value, string $key): void
    {
        $step = $this->steps::tryFrom($key);

        if (! $step || ! $this->checklist()->toggle($step, $value)) {
            Flux::toast(variant: 'warning', text: 'Los pasos se marcan en orden y se desmarcan desde el último.');
        }

        $this->syncChecks();
        $this->dispatch('items-step-updated');
    }

    public function canToggle(StepFlow $step): bool
    {
        return $this->checklist()->canToggle($step);
    }

    public function reachedAt(StepFlow $step): ?CarbonInterface
    {
        return $this->checklist()->reachedAt($step);
    }

    public function remove(): void
    {
        if (! $this->removable) {
            return;
        }

        $this->record->delete();

        $this->dispatch('items-step-updated');
        Flux::toast(text: 'Ítem eliminado de la lista.');
    }

    private function checklist(): StepChecklist
    {
        return new StepChecklist($this->record, $this->steps);
    }

    private function syncChecks(): void
    {
        $this->checks = [];

        foreach ($this->steps::cases() as $step) {
            $this->checks[$step->value] = $this->checklist()->isChecked($step);
        }
    }
};

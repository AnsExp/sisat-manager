<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Support\Boards\Board;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Modal para programar una actividad en el año que muestra el programa.
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    public int $year;

    public string $name = '';

    public ?int $month = null;

    public ?int $invited = null;

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'program');
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'month' => ['required', 'integer', 'between:1,12'],
            'invited' => ['required', 'integer', 'min:1'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['name' => 'actividad', 'month' => 'mes', 'invited' => 'convocados'];
    }

    public function submit(): void
    {
        $this->name = trim($this->name);
        $this->validate();

        $this->activity->results()->create([
            'company_id' => $this->company->id,
            'results' => [
                'activity' => ['name' => $this->name],
                'year' => $this->year,
                'month' => $this->month,
                'invited' => $this->invited,
                'execution' => null,
            ],
        ]);

        $this->reset('name', 'month', 'invited');
        $this->dispatch('program-board-updated');

        Flux::modal('program-board-store')->close();
        Flux::toast(variant: 'success', text: 'Actividad programada.');
    }
};

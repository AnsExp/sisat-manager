<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\Boards\Board;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Modal que hace avanzar un caso a su siguiente etapa. Guarda la etapa nueva en
 * results.stages.{etapa} (fecha, detalle, evidencia, usuario y timestamp) y
 * actualiza results.status; las etapas anteriores no se tocan.
 */
new class extends Component
{
    use WithFileUploads;

    public Company $company;

    public SisatActivity $activity;

    public ?SisatResult $case = null;

    public ?string $from = null;

    public ?string $to = null;

    public ?string $date = null;

    public ?string $details = null;

    public ?TemporaryUploadedFile $document = null;

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'cases');
    }

    #[On('case-board-advance')]
    public function open(int $id): void
    {
        $this->resetForm();

        $case = Board::find($this->activity, $this->company, $id);
        $next = Board::nextStage($this->config['stages'], $case?->results['status'] ?? null);

        if (! $next) {
            Flux::toast('El registro no existe o ya está en la última etapa.', variant: 'warning');

            return;
        }

        $this->case = $case;
        $this->from = $case->results['status'];
        $this->to = $next;
        $this->date = now()->toDateString();

        Flux::modal('case-board-advance')->show();
    }

    protected function rules(): array
    {
        return [
            'date' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.($this->case?->results['date'] ?? '1900-01-01')],
            'details' => ['required', 'string', 'min:3'],
            'document' => ['nullable', 'file', 'mimetypes:application/pdf', 'max:2048'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['date' => 'fecha', 'details' => 'detalle', 'document' => 'evidencia'];
    }

    public function submit(): void
    {
        $this->validate();

        $case = $this->case?->fresh();

        // El caso pudo moverse en otra pestaña mientras el modal estaba abierto.
        if (($case?->results['status'] ?? null) !== $this->from) {
            $this->finish('El registro pasó a otra etapa mientras se editaba. Revise el tablero.', 'warning');

            return;
        }

        $results = $case->results;
        $results['status'] = $this->to;
        $results['stages'][$this->to] = Board::stamp() + [
            'date' => $this->date,
            'details' => $this->details,
            'document' => Board::storeDocument($this->document, $this->activity, $this->company, "{$case->id}-{$this->to}"),
        ];

        $case->update(['results' => $results]);

        $this->finish("#{$case->id}: {$this->config['stages'][$this->to]}.");
    }

    private function finish(string $message, ?string $variant = null): void
    {
        $this->resetForm();
        $this->dispatch('case-board-updated');

        Flux::modal('case-board-advance')->close();
        Flux::toast($message, variant: $variant);
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->reset(['case', 'from', 'to', 'date', 'details', 'document']);
    }
};

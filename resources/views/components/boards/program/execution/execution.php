<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\Boards\Board;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Modal para registrar la ejecución de una actividad del programa.
 */
new class extends Component
{
    use WithFileUploads;

    public Company $company;

    public SisatActivity $activity;

    public ?SisatResult $item = null;

    public string $date = '';

    public ?int $participants = null;

    public ?int $invited = null;

    public ?TemporaryUploadedFile $document = null;

    #[On('program-board-execute')]
    public function open(int $id): void
    {
        $this->resetValidation();
        $this->reset(['item', 'participants', 'document']);

        $item = Board::find($this->activity, $this->company, $id);

        if (! $item || ! empty($item->results['execution'])) {
            Flux::toast('La actividad no existe o ya tiene su ejecución registrada.', variant: 'warning');

            return;
        }

        $this->item = $item;
        $this->date = now()->toDateString();
        $this->invited = $item->results['invited'];

        Flux::modal('program-board-execution')->show();
    }

    protected function rules(): array
    {
        return [
            'date' => ['required', 'date', 'before_or_equal:today'],
            'invited' => ['required', 'integer', 'min:1'],
            'participants' => ['required', 'integer', 'min:0'],
            'document' => ['nullable', 'file', 'mimetypes:application/pdf', 'max:2048'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['date' => 'fecha de ejecución', 'participants' => 'participantes', 'invited' => 'convocados', 'document' => 'evidencia'];
    }

    public function submit(): void
    {
        $this->validate();

        $item = $this->item->fresh();
        $results = $item->results;
        $results['execution'] = Board::stamp() + [
            'date' => $this->date,
            'participants' => $this->participants,
            'invited' => $this->invited,
            'document' => Board::storeDocument($this->document, $this->activity, $this->company, "{$item->id}-execution"),
        ];

        $item->update(['results' => $results]);

        $this->reset(['item', 'participants', 'document']);
        $this->dispatch('program-board-updated');

        Flux::modal('program-board-execution')->close();
        Flux::toast(variant: 'success', text: 'Ejecución registrada.');
    }
};

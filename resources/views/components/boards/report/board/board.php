<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\Boards\Board;
use Flux\Flux;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Informes por período (patrón «report» de la maqueta): análisis semestrales,
 * informes anuales…
 *
 * Un informe por registro:
 *   results = [
 *     'period' => ['label' => …],
 *     'sections' => ['{sección}' => ['at' => …, 'user_id' => …]],
 *     'issued' => null | ['date' => …, 'to' => …, 'document' => …, 'at' => …, 'user_id' => …],
 *   ]
 * Solo se emite con todas las secciones listas. Avance: emitidos ÷ informes.
 */
new class extends Component
{
    use WithFileUploads;

    public Company $company;

    public SisatActivity $activity;

    public ?int $selectedId = null;

    /** Formulario «Agregar período». */
    public string $label = '';

    /** Formulario «Emitir informe». */
    public string $issuedOn = '';

    public string $deliveredTo = '';

    public ?TemporaryUploadedFile $document = null;

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'report');
    }

    /**
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function reports(): Collection
    {
        return Board::records($this->activity, $this->company)
            ->filter(fn (SisatResult $record) => isset($record->results['period']['label']))
            ->sortBy('id')
            ->values();
    }

    #[Computed]
    public function selected(): ?SisatResult
    {
        return $this->reports->firstWhere('id', $this->selectedId) ?? $this->reports->last();
    }

    public function select(int $id): void
    {
        $this->selectedId = $id;
        unset($this->selected);
    }

    public function addPeriod(): void
    {
        $this->label = trim($this->label);
        $this->validate(['label' => ['required', 'string', 'max:80']], [], ['label' => 'período']);

        $report = $this->activity->results()->create([
            'company_id' => $this->company->id,
            'results' => ['period' => ['label' => $this->label], 'sections' => [], 'issued' => null],
        ]);

        $this->reset('label');
        $this->selectedId = $report->id;
        $this->reload();

        Flux::modal('report-board-period')->close();
    }

    public function toggleSection(string $section): void
    {
        $report = $this->selected?->fresh();

        if (! $report || ! empty($report->results['issued']) || ! isset($this->config['sections'][$section])) {
            return;
        }

        $results = $report->results;

        if (isset($results['sections'][$section])) {
            unset($results['sections'][$section]);
        } else {
            $results['sections'][$section] = Board::stamp();
        }

        $report->update(['results' => $results]);
        $this->reload();
    }

    public function isComplete(SisatResult $report): bool
    {
        return count(array_intersect_key($report->results['sections'] ?? [], $this->config['sections'])) === count($this->config['sections']);
    }

    public function openIssue(): void
    {
        $this->resetValidation();
        $this->reset(['deliveredTo', 'document']);
        $this->issuedOn = now()->toDateString();

        Flux::modal('report-board-issue')->show();
    }

    public function issue(): void
    {
        $this->validate([
            'issuedOn' => ['required', 'date', 'before_or_equal:today'],
            'deliveredTo' => ['required', 'string', 'max:160'],
            'document' => ['nullable', 'file', 'mimetypes:application/pdf', 'max:4096'],
        ], [], ['issuedOn' => 'fecha de emisión', 'deliveredTo' => 'entregado a', 'document' => 'constancia']);

        $report = $this->selected?->fresh();

        if (! $report || ! $this->isComplete($report)) {
            Flux::toast('Complete todas las secciones antes de emitir el informe.', variant: 'warning');

            return;
        }

        $results = $report->results;
        $results['issued'] = Board::stamp() + [
            'date' => $this->issuedOn,
            'to' => $this->deliveredTo,
            'document' => Board::storeDocument($this->document, $this->activity, $this->company, "{$report->id}-issued"),
        ];
        $report->update(['results' => $results]);

        $this->reset(['deliveredTo', 'document']);
        $this->reload();

        Flux::modal('report-board-issue')->close();
        Flux::toast(variant: 'success', text: 'Informe emitido.');
    }

    public function remove(): void
    {
        $report = $this->selected;

        if ($report && empty($report->results['issued'])) {
            $report->delete();
            $this->selectedId = null;
            $this->reload();
        }
    }

    private function reload(): void
    {
        unset($this->reports, $this->selected);
    }
};

<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\Boards\Board;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Ciclo de vida de un documento (patrón «document» de la maqueta): planes y
 * evaluaciones que la empresa mantiene vigentes.
 *
 * Un solo registro por empresa:
 *   results = [
 *     'stage' => 'draft' | 'review' | 'approved' | 'current',
 *     'stages' => ['{etapa}' => ['at' => …, 'user_id' => …]],
 *     'checks' => ['{contenido}' => ['at' => …, 'user_id' => …]],
 *     'versions' => [['name' => …, 'notes' => …, 'document' => […], 'at' => …, 'user_id' => …], …],
 *   ]
 * Para aprobar hay que marcar todos los contenidos mínimos (config.checklist);
 * si luego se desmarca uno, el documento vuelve a revisión.
 */
new class extends Component
{
    use WithFileUploads;

    public const STAGES = [
        'draft' => 'Borrador',
        'review' => 'En revisión',
        'approved' => 'Aprobado',
        'current' => 'Vigente',
    ];

    public Company $company;

    public SisatActivity $activity;

    /** Formulario «Subir nueva versión». */
    public string $name = '';

    public ?string $notes = null;

    public ?TemporaryUploadedFile $file = null;

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'document');
    }

    #[Computed]
    public function record(): SisatResult
    {
        return Board::records($this->activity, $this->company)->first()
            ?? $this->activity->results()->create([
                'company_id' => $this->company->id,
                'results' => ['stage' => 'draft', 'stages' => ['draft' => Board::stamp()], 'checks' => [], 'versions' => []],
            ]);
    }

    public function isComplete(): bool
    {
        return count(array_intersect_key($this->record->results['checks'] ?? [], $this->config['checklist'])) === count($this->config['checklist']);
    }

    public function nextStage(): ?string
    {
        $keys = array_keys(self::STAGES);

        return $keys[array_search($this->record->results['stage'], $keys, true) + 1] ?? null;
    }

    public function advance(): void
    {
        $next = $this->nextStage();

        if (! $next) {
            return;
        }

        if (in_array($next, ['approved', 'current'], true) && ! $this->isComplete()) {
            Flux::toast('Marque todos los contenidos mínimos antes de aprobar.', variant: 'warning');

            return;
        }

        $this->save(function (array $results) use ($next) {
            $results['stage'] = $next;
            $results['stages'][$next] = Board::stamp();

            return $results;
        });

        Flux::toast('Documento: '.self::STAGES[$next].'.');
    }

    public function toggleCheck(string $key): void
    {
        if (! isset($this->config['checklist'][$key])) {
            return;
        }

        $this->save(function (array $results) use ($key) {
            if (isset($results['checks'][$key])) {
                unset($results['checks'][$key]);

                // Un documento aprobado o vigente al que le falta un contenido vuelve a revisión.
                if (in_array($results['stage'], ['approved', 'current'], true)) {
                    $results['stage'] = 'review';
                    $results['stages']['review'] = Board::stamp();
                }
            } else {
                $results['checks'][$key] = Board::stamp();
            }

            return $results;
        });
    }

    public function uploadVersion(): void
    {
        $this->name = trim($this->name);
        $this->validate([
            'name' => ['required', 'string', 'max:160'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'file' => ['required', 'file', 'mimetypes:application/pdf', 'max:4096'],
        ], [], ['name' => 'documento', 'notes' => 'cambios', 'file' => 'archivo']);

        $number = count($this->record->results['versions'] ?? []) + 1;
        $document = Board::storeDocument($this->file, $this->activity, $this->company, "v{$number}");

        $this->save(function (array $results) use ($document) {
            $results['versions'][] = Board::stamp() + ['name' => $this->name, 'notes' => $this->notes, 'document' => $document];

            return $results;
        });

        $this->reset(['name', 'notes', 'file']);

        Flux::modal('document-board-version')->close();
        Flux::toast(variant: 'success', text: 'Versión subida.');
    }

    public function download(int $index)
    {
        $document = $this->record->results['versions'][$index]['document'] ?? null;

        if (! $document || ! Storage::disk('local')->exists($document['path'])) {
            Flux::toast('No se encontró el archivo.', variant: 'warning');

            return;
        }

        return Storage::disk('local')->download($document['path'], Str::slug(pathinfo($document['name'], PATHINFO_FILENAME)).'.pdf');
    }

    /**
     * @param  callable(array): array  $change
     */
    private function save(callable $change): void
    {
        $record = $this->record->fresh();
        $record->update(['results' => $change($record->results)]);

        unset($this->record);
    }
};

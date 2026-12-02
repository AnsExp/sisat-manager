<?php

use App\Models\SisatActivity;
use App\Models\SisatResult;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Mapeo de procesos de la actividad laboral y métodos de trabajo (literal 1.a).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use WithFileUploads;

    public SisatActivity $activity;

    public ?SisatResult $result = null;

    public ?TemporaryUploadedFile $document = null;

    #[On('process-map')]
    public function processMap(int $resultId)
    {
        $this->result = SisatResult::find($resultId);
        Flux::modal('document-mapping')->show();
    }

    public function rules()
    {
        return [
            'document' => ['required', 'file', 'max:2048'],
        ];
    }

    public function submit()
    {
        $this->validate();

        DB::transaction(function () {

            $storage = Storage::disk('local');

            $sha256 = hash_file('sha256', $this->document->getRealPath());

            $path = sprintf(
                '%s/%s/%s.%s',
                $this->activity->module->slug,
                $this->activity->slug,
                $sha256,
                $this->document->getClientOriginalExtension(),
            );

            $storage->put($path, $this->document->getContent());

            $results = $this->result->results;

            $results['process_map'] = [
                'path' => $path,
                'filename' => $this->document->getClientOriginalName(),
                'sha256' => $sha256,
            ];

            $this->result->results = $results;
            $this->result->save();

            Flux::modal('document-mapping')->close();
            Flux::toast('Se ha subido el documento correctamente.');

            $this->dispatch("update-row-{$this->result->id}");
            $this->reset('document');
            $this->document = null;

        });
    }
};

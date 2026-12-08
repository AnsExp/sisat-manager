<?php

use App\Models\Company;
use App\Models\SisatActivity;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Documentos generales de la actividad: evidencias o anexos que no entran en el cálculo del avance.
 *
 * TODO: por ahora los datos son estáticos y viven solo en memoria; falta conectar el modelo y el almacenamiento.
 */
new class extends Component
{
    use WithFileUploads;

    public Company $company;

    public SisatActivity $activity;

    /**
     * @var array<TemporaryUploadedFile>
     */
    public array $documents = [];

    /**
     * Archivos de la carga en curso; se suman a $documents para poder cargar en varias tandas.
     *
     * @var array<TemporaryUploadedFile>
     */
    public array $uploads = [];

    protected function rules()
    {
        return [
            'documents' => ['required', 'array', 'min:1'],
            'documents.*' => ['required', 'file', 'max:10240'],
        ];
    }

    /**
     * Agrega la nueva tanda a la lista, omitiendo archivos ya elegidos (mismo nombre y tamaño).
     */
    public function updatedUploads()
    {
        $selected = array_map(fn (TemporaryUploadedFile $file) => $this->fileId($file), $this->documents);

        foreach ($this->uploads as $file) {
            if (! in_array($this->fileId($file), $selected, true)) {
                $this->documents[] = $file;
                $selected[] = $this->fileId($file);
            }
        }

        $this->uploads = [];
        $this->resetValidation();
    }

    private function fileId(TemporaryUploadedFile $file): string
    {
        return $file->getClientOriginalName().'|'.$file->getSize();
    }

    /**
     * Quita un archivo de la selección por su posición en la lista.
     */
    public function removeDocument(int $index)
    {
        array_splice($this->documents, $index, 1);
        $this->resetValidation();
    }

    public function fileStyle(string $extension): array
    {
        return match ($extension) {
            'pdf' => ['icon' => 'document-text', 'class' => 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400'],
            'doc', 'docx' => ['icon' => 'document-text', 'class' => 'bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400'],
            'xls', 'xlsx' => ['icon' => 'table-cells', 'class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400'],
            'jpg', 'jpeg', 'png' => ['icon' => 'photo', 'class' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400'],
            default => ['icon' => 'document', 'class' => 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400'],
        };
    }

    public function clear()
    {
        $this->reset('documents', 'uploads');
    }

    public function submit()
    {
        $this->validate();
        DB::transaction(function () {
            $storage = storage();
            $basepath = sprintf('%s/%s/%s',
                $this->company->slug,
                $this->activity->module->slug,
                $this->activity->slug,
            );
            $key = sprintf('%s-%s-%s',
                $this->company->slug,
                $this->activity->module->slug,
                $this->activity->slug,
            );
            foreach ($this->documents as $document) {
                $sha256 = sha256($document->getContent());
                $path = "$basepath/{$sha256}.{$document->getClientOriginalExtension()}";
                $this->activity->documents()->create([
                    'key' => $key,
                    'sha256' => $sha256,
                    'filepath' => $path,
                    'filename' => $document->getClientOriginalName(),
                ]);
                $storage->put($path, $document->getContent());
            }
            $this->reset('documents');
            $this->dispatch('upload-documents');
            Flux::toast('Se han subido nuevos documentos a la actividad');
            Flux::modal('activity-document-store')->close();
        });
    }
};

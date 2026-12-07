<?php

use App\Models\Employee;
use Flux\Flux;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public ?TemporaryUploadedFile $document = null;

    public Employee $employee;

    protected function rules()
    {
        return [
            'document' => ['required', 'mimetypes:application/pdf', 'max:2048'],
        ];
    }

    /**
     * Quita el archivo elegido y los errores (también al cerrar el modal).
     */
    public function clearDocument()
    {
        $this->document = null;
        $this->resetValidation();
    }

    public function submit()
    {
        $this->validate();

        $storage = storage();
        $hash = sha256($this->document->getContent());

        $path = sprintf(
            'employees/%s/%s/%s.%s',
            $this->employee->company->slug,
            $this->employee->id_card,
            $hash,
            $this->document->getClientOriginalExtension(),
        );

        $storage->put($path, $this->document->getContent());

        $this->employee->documents()->create([
            'filename' => $this->document->getClientOriginalName(),
            'filepath' => $path,
            'sha256' => $hash,
        ]);

        $this->document = null;
        $this->dispatch('upload-document');
        Flux::modal('document-store')->close();
    }
};

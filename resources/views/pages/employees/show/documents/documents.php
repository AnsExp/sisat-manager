<?php

use App\Models\Employee;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {

    use WithPagination;

    public Employee $employee;

    public function mount(Employee $employee)
    {
        $this->employee = $employee;
    }

    #[Computed]
    public function data()
    {
        return $this->employee->documents()->latest()->paginate(10);
    }

    /**
     * Tras subir un documento, vuelve a la primera página para verlo (los más recientes van primero).
     */
    #[On('upload-document')]
    public function documentUploaded()
    {
        $this->resetPage();
    }

    public function download(int $documentId)
    {
        // Solo documentos de este trabajador: nunca una ruta enviada por el navegador
        $document = $this->employee->documents()->findOrFail($documentId);
        $storage = storage();

        if (! $storage->exists($document->filepath)) {
            Flux::toast('No se encontró el archivo dentro del sistema.');

            return;
        }

        return response()->streamDownload(
            function () use ($storage, $document): void {
                echo $storage->get($document->filepath);
            },
            $document->filename ?: "{$this->employee->id_card}.pdf"
        );
    }
};

<?php

use App\Models\Company;
use App\Models\Employee;
use App\Models\SisatActivity;
use Flux\Flux;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public ?Employee $employee = null;

    public SisatActivity $activity;

    public Company $company;

    #[On('document-list')]
    public function documentList(int $employeeId)
    {
        $this->employee = Employee::where('company_id', $this->company->id)->find($employeeId);
        $this->resetPage();
        unset($this->data);
        Flux::modal('document-list')->show();
    }

    #[On('upload-document')]
    public function refreshDocuments()
    {
        unset($this->data);
    }

    #[Computed]
    public function data()
    {
        if ($this->employee === null) {
            return new LengthAwarePaginator([], 0, 10);
        }

        return $this->activity
            ->results()
            ->where('company_id', $this->company->id)
            ->where('results->employee->id', $this->employee->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    public function download(int $idResult)
    {
        if ($this->employee === null) {
            return;
        }

        $result = $this->activity
            ->results()
            ->where('company_id', $this->company->id)
            ->where('results->employee->id', $this->employee->id)
            ->find($idResult);

        $evaluation = $result?->results['evaluation'] ?? null;
        $path = $evaluation['path'] ?? null;
        $storage = Storage::disk('local');

        if ($path === null || ! $storage->exists($path)) {
            Flux::toast('No se encontró el archivo dentro del sistema.', variant: 'danger');

            return;
        }

        return $storage->download($path, $evaluation['filename'] ?? basename($path));
    }
};

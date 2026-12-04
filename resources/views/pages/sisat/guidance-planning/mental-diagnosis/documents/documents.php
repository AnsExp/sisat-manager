<?php

use App\Models\Company;
use App\Models\Employee;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use Flux\Flux;
use Illuminate\Pagination\LengthAwarePaginator;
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
        $storage = storage();
        $result = SisatResult::find($idResult);

        if (! $storage->exists($result->results['evaluation']['path'] ?? '')) {
            Flux::toast('No se encontró el archivo dentro del sistema.', variant: 'danger');

            return;
        }

        return download($result->results['evaluation']['path'], $result->results['evaluation']['filename']);
    }
};

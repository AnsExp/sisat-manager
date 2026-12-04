<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Support\GeneralDiagnosisQuery;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public Company $company;

    public SisatActivity $activity;

    public string $filter = 'all';

    public function updatedFilter()
    {
        $this->resetPage();
    }

    #[Computed]
    #[On('upload-document')]
    public function data()
    {
        $diagnosis = new GeneralDiagnosisQuery($this->company, $this->activity);

        $query = match ($this->filter) {
            'diagnosis' => $diagnosis->diagnosed(),
            'without_diagnosis' => $diagnosis->undiagnosed(),
            default => $diagnosis->employees(),
        };

        return $query->orderBy('employees.first_name')->paginate(10);
    }

    public function employeeHasDocument(int $employeeId)
    {
        return SisatActivity::findBySlug('physical_diagnosis')
            ->results()
            ->where('company_id', $this->company->id)
            ->where('results->employee->id', $employeeId)
            ->exists();
    }

    public function downloadDocument(int $employeeId)
    {
        Log::info($employeeId);
    }
};

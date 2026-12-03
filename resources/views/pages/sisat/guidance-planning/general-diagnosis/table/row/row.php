<?php

use App\Models\Employee;
use App\Models\SisatActivity;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

new class extends Component
{
    public Employee $employee;

    public SisatActivity $activity;

    public function employeeHasDocument(int $employeeId)
    {
        return $this->activity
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

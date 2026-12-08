<?php

use App\Enums\CompanyCategory;
use App\Enums\RiskLevel;
use App\Models\Company;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Empresas')] class extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    #[On('reload-data')]
    public function reloadData()
    {
        $this->resetPage();
    }

    #[Computed]
    public function data()
    {
        return Company::with('ciiu')
            ->withCount('employees')
            ->when($this->search, fn ($query) => $query->where(
                fn ($query) => $query->whereLike('name', "%{$this->search}%")->orWhereLike('ruc', "%{$this->search}%")
            ))
            ->orderBy('name')
            ->paginate(10);
    }

    #[Computed]
    public function metrics()
    {
        $byLevel = Company::join('ciius', 'ciius.id', '=', 'companies.ciiu_id')
            ->selectRaw('ciius.level, count(*) as total')
            ->groupBy('ciius.level')
            ->pluck('total', 'level');

        return [
            'companies' => $byLevel->sum(),
            'levels' => collect([RiskLevel::HIGH, RiskLevel::MEDIUM, RiskLevel::LOW])
                ->mapWithKeys(fn (RiskLevel $level) => [$level->value => $byLevel[$level->value] ?? 0]),
        ];
    }

    public function category(Company $company)
    {
        return CompanyCategory::fromCompany($company)?->label() ?? '-';
    }

    public function delete(int $id)
    {
        Company::destroy($id);
        $this->resetPage();
    }
};

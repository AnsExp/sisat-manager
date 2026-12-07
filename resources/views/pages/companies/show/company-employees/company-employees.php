<?php

use App\Models\Company;
use App\Models\Position;
use App\Models\SisatModule;
use App\Models\Workspace;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public Collection $modules;

    public Company $company;

    public string $delimitFilter = '';

    public int $delimitValue = 0;

    public string $search = '';

    public function mount(Company $company)
    {
        $this->company = $company;
        $this->modules = SisatModule::all();
    }

    #[On('delimit-data')]
    public function delimitData(string $filter, int $value)
    {
        $this->delimitFilter = $filter;
        $this->delimitValue = $value;
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    /**
     * Human readable name of the active area/position filter.
     */
    #[Computed]
    public function filterLabel(): string
    {
        return match ($this->delimitFilter) {
            'position' => 'Cargo: '.Position::find($this->delimitValue)?->name,
            'workspace' => 'Área: '.Workspace::find($this->delimitValue)?->name,
            default => 'Todos los empleados',
        };
    }

    #[Computed]
    public function employees()
    {
        $query = $this->company->employees()->getQuery()->with(['workspace', 'position']);
        $query->orderBy('first_name');

        if ($this->delimitFilter === 'position') {
            $query->where('position_id', $this->delimitValue);
        } elseif ($this->delimitFilter === 'workspace') {
            $query->where('workspace_id', $this->delimitValue);
        }

        if ($this->search !== '') {
            $query->where(fn ($query) => $query
                ->whereLike('first_name', "%{$this->search}%")
                ->orWhereLike('second_first_name', "%{$this->search}%")
                ->orWhereLike('last_name', "%{$this->search}%")
                ->orWhereLike('second_last_name', "%{$this->search}%")
                ->orWhereLike('id_card', "%{$this->search}%"));
        }

        return $query->paginate(10);
    }
};

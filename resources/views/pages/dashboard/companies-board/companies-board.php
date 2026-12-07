<?php

use App\Models\Company;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Pizarrón del dashboard: una tarjeta por empresa que enlaza a su ficha.
 */
new class extends Component
{
    /**
     * @return Collection<int, Company>
     */
    #[Computed]
    public function companies(): Collection
    {
        return Company::with('ciiu')->orderBy('name')->get();
    }
};

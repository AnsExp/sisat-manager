<?php

use App\Enums\CompanyCategory;
use App\Models\Company;
use Livewire\Component;

new class extends Component
{
    public Company $company;

    public float $progress = 0;

    /**
     * Company category, or null when the company fits in none of them.
     */
    public function category(): ?CompanyCategory
    {
        try {
            return CompanyCategory::fromCompany($this->company);
        } catch (DomainException) {
            return null;
        }
    }
};

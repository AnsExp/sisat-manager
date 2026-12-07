@php
    /**
     * @var App\Models\Company $company
     */
@endphp

<div class="space-y-6">
    <x-sisat-header-action>
        <flux:modal.trigger name="document-store">
            <flux:button size="sm" variant="primary">Subir Documento</flux:button>
        </flux:modal.trigger>
    </x-sisat-header-action>
    <livewire:pages::sisat.guidance-planning.management-planning.document-store :company="$company" />
    <livewire:pages::sisat.guidance-planning.management-planning.documents-table :company="$company" />
</div>
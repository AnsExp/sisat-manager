<div class="flex flex-wrap items-center gap-2">
    <flux:modal.trigger name="generate-occupational-certificate">
        <flux:button size="sm" variant="primary" icon="document-check">Certificado ocupacional</flux:button>
    </flux:modal.trigger>

    <flux:modal.trigger name="upload-certificate">
        <flux:button size="sm" icon="arrow-up-tray">Subir documento</flux:button>
    </flux:modal.trigger>

    <flux:dropdown align="end">
        <flux:button size="sm" icon="arrow-down-tray" icon:trailing="chevron-down">Descargar</flux:button>
        <flux:menu>
            <flux:menu.item icon="shield-check" wire:click="downloadTreatmentAuthorization">
                Autorización de tratamiento
            </flux:menu.item>
            <flux:menu.item icon="lock-closed" wire:click="downloadConfidentialityAgreement">
                Acuerdo de confidencialidad
            </flux:menu.item>
        </flux:menu>
    </flux:dropdown>

    <livewire:pages::employees.show.actions.upload-certificate :employee="$employee" />
    <livewire:pages::employees.show.actions.occupational-certificate :employee="$employee" />
</div>

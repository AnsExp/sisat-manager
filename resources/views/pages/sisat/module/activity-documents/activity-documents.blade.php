@php
    /**
     * @var array<int, array<string, mixed>> $documents
     * @var ?Livewire\Features\SupportFileUploads\TemporaryUploadedFile $file
     */
@endphp

<div class="contents">

    <flux:modal.trigger name="activity-documents">
        <flux:button size="sm" icon="paper-clip">
            Anexos
            <flux:badge size="sm">
                {{ $documentsCount }}
            </flux:badge>
        </flux:button>
    </flux:modal.trigger>

    <flux:modal.trigger name="activity-document-store">
        <flux:button size="sm" icon="arrow-up-tray">Importar</flux:button>
    </flux:modal.trigger>

    @if ($this->documentExists())
        <flux:button size="sm" icon="arrow-down-tray" wire:click="downloadActivityDocument">
            Exportar
        </flux:button>
    @endif

</div>
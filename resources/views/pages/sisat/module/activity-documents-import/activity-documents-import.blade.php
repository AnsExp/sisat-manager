@php
    /**
     * @var array<Livewire\Features\SupportFileUploads\TemporaryUploadedFile> $documents
     */
@endphp

<flux:modal name="activity-document-store">
    <form class="space-y-6" wire:submit="submit">
        <div class="flex items-start gap-3">
            <div
                class="flex size-10 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                <flux:icon name="document-arrow-up" class="size-5" />
            </div>
            <div>
                <flux:heading size="lg">Importar documento</flux:heading>
                <flux:text class="mt-1">Se adjuntará como anexo de la actividad.</flux:text>
            </div>
        </div>

        <div class="space-y-3">
            @foreach($documents as $document)
            @php($style = $this->fileStyle(strtolower($document->getClientOriginalExtension())))
                <div wire:key="document-{{ $document->getFilename() }}"
                    class="flex items-center gap-3 rounded-lg border border-zinc-200 px-4 py-3 dark:border-zinc-700">
                    <div @class(['flex size-9 shrink-0 items-center justify-center rounded-lg', $style['class']])>
                        <flux:icon :name="$style['icon']" class="size-5" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-medium text-zinc-800 dark:text-white">
                            {{ $document->getClientOriginalName() }}
                        </div>
                    </div>
                    <flux:button type="button" size="xs" variant="ghost" icon="x-mark"
                        wire:click="removeDocument({{ $loop->index }})" />
                </div>
                @endforeach

            {{-- Zona de carga siempre visible: grande sin archivos, compacta para agregar más. Atenuada mientras sube --}}
            <label wire:key="documents-dropzone" wire:loading.class="pointer-events-none opacity-50"
                wire:target="uploads" @class([
                    'relative flex cursor-pointer items-center rounded-lg border-2 border-dashed border-zinc-300 text-center transition hover:border-zinc-400 hover:bg-zinc-50 dark:border-zinc-600 dark:hover:border-zinc-500 dark:hover:bg-zinc-800/50',
                    'flex-col gap-2 px-6 py-8' => count($documents) === 0,
                    'justify-center gap-2 px-4 py-3' => count($documents) > 0,
                ])>
                @if (count($documents) === 0)
                    <flux:icon name="arrow-up-tray" class="size-6 text-zinc-400" />
                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-200">
                        Haz clic o arrastra el archivo aquí
                    </span>
                    <span class="text-xs text-zinc-500">PDF, Word, Excel o imagen · máximo 10 MB</span>
                @else
                    <flux:icon name="plus" variant="micro" class="text-zinc-400" />
                    <span class="text-sm font-medium text-zinc-600 dark:text-zinc-300">Agregar más archivos</span>
                @endif
                <input type="file" wire:model="uploads" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png"
                    class="absolute inset-0 cursor-pointer opacity-0" multiple />
            </label>

            <flux:error name="file" />
        </div>

        <div class="flex justify-end gap-2">
            <flux:modal.close>
                <flux:button type="button" size="sm" wire:click="clear" variant="ghost">Cancelar</flux:button>
            </flux:modal.close>
            <flux:button type="submit" size="sm" variant="primary" icon="arrow-up-tray"
                :disabled="count($documents)===0">
                Importar
            </flux:button>
        </div>
    </form>
</flux:modal>
<div>
    <flux:modal name="document-store" class="w-full md:w-[28rem]" wire:close="clearDocument">
        <form class="space-y-6" wire:submit.prevent="submit">
            {{-- Encabezado --}}
            <div class="flex items-start gap-3">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                    <flux:icon name="document-arrow-up" class="size-5" />
                </div>
                <div>
                    <flux:heading size="lg">Subir certificado médico</flux:heading>
                    <flux:text class="mt-1">Adjunta el certificado como evidencia de ausencia o enfermedad.</flux:text>
                </div>
            </div>

            {{-- Zona de carga: clic o arrastrar; muestra el progreso mientras sube --}}
            <div x-data="{ uploading: false, progress: 0 }"
                x-on:livewire-upload-start="uploading = true; progress = 0"
                x-on:livewire-upload-progress="progress = $event.detail.progress"
                x-on:livewire-upload-finish="uploading = false"
                x-on:livewire-upload-error="uploading = false"
                class="space-y-3">

                @if ($document)
                    <div class="flex items-center gap-3 rounded-lg border border-zinc-200 px-4 py-3 dark:border-zinc-700">
                        <flux:icon name="document-text" class="size-6 shrink-0 text-rose-500" />
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-sm font-medium text-zinc-800 dark:text-white">
                                {{ $document->getClientOriginalName() }}
                            </div>
                            <div class="text-xs text-zinc-500">{{ number_format($document->getSize() / 1024, 0) }} KB · PDF</div>
                        </div>
                        <flux:tooltip content="Quitar archivo">
                            <flux:button type="button" size="xs" variant="ghost" icon="x-mark" wire:click="clearDocument" />
                        </flux:tooltip>
                    </div>
                @else
                    <label x-show="!uploading"
                        class="relative flex cursor-pointer flex-col items-center gap-2 rounded-lg border-2 border-dashed border-zinc-300 px-6 py-8 text-center transition hover:border-zinc-400 hover:bg-zinc-50 dark:border-zinc-600 dark:hover:border-zinc-500 dark:hover:bg-zinc-800/50">
                        <flux:icon name="arrow-up-tray" class="size-6 text-zinc-400" />
                        <span class="text-sm font-medium text-zinc-700 dark:text-zinc-200">Haz clic o arrastra el archivo aquí</span>
                        <span class="text-xs text-zinc-500">Solo PDF · máximo 2 MB</span>
                        <input type="file" accept="application/pdf" wire:model="document"
                            class="absolute inset-0 cursor-pointer opacity-0" />
                    </label>

                    <div x-show="uploading" style="display: none" class="space-y-2 rounded-lg border border-zinc-200 px-4 py-5 dark:border-zinc-700">
                        <div class="flex justify-between text-xs text-zinc-500">
                            <span>Cargando archivo…</span>
                            <span class="tabular-nums" x-text="progress + '%'"></span>
                        </div>
                        <div class="h-1.5 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700">
                            <div class="h-full rounded-full bg-zinc-800 transition-all dark:bg-zinc-200"
                                x-bind:style="`width: ${progress}%`"></div>
                        </div>
                    </div>
                @endif

                <flux:error name="document" />
            </div>

            {{-- Acciones --}}
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button type="button" variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" icon="arrow-up-tray" :disabled="! $document">
                    Subir
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>

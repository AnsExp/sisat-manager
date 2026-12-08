@php
    /**
     * @var Illuminate\Pagination\LengthAwarePaginator<int, App\Models\Document> $documents
     */
    $documents = $this->data;
@endphp

{{-- Listado de anexos --}}
<flux:modal name="activity-documents" variant="flyout" class="w-full md:w-[34rem]">
    <div class="space-y-6">
        <div class="flex items-start justify-between gap-4 pr-8">
            <div>
                <flux:heading size="lg">Anexos de la actividad</flux:heading>
                <flux:text class="mt-1">
                    Evidencias y documentos de respaldo. No intervienen en el cálculo del avance.
                </flux:text>
            </div>
        </div>

        <div class="flex items-center justify-between border-b border-zinc-200 pb-3 dark:border-zinc-700">
            <flux:text size="sm">
                {{ $documents->total() }} {{ $documents->total() === 1 ? 'documento' : 'documentos' }}
            </flux:text>
            <flux:modal.trigger name="activity-document-store">
                <flux:button size="sm" variant="primary" icon="arrow-up-tray">Importar</flux:button>
            </flux:modal.trigger>
        </div>

        <div class="space-y-3">
            @forelse ($documents as $document)
                @php
                    $extension = strtolower(pathinfo($document->filename, PATHINFO_EXTENSION));
                    $style = $this->fileStyle($extension);
                @endphp
                <div wire:key="activity-document-{{ $document->id }}"
                    class="flex items-center gap-3 rounded-lg border border-zinc-200 px-4 py-3 transition hover:border-zinc-300 dark:border-zinc-700 dark:hover:border-zinc-600">
                    <div @class(['flex size-10 shrink-0 items-center justify-center rounded-lg', $style['class']])>
                        <flux:icon :name="$style['icon']" class="size-5" />
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-medium text-zinc-800 dark:text-white" title="{{ $document->filename }}">
                            {{ $document->filename }}
                        </div>
                        <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                            <span class="font-medium uppercase">{{ $extension ?: 'archivo' }}</span>
                            <span aria-hidden="true">·</span>
                            <span class="tabular-nums">{{ $document->created_at?->format('d/m/Y H:i') ?? '—' }}</span>
                        </div>
                    </div>

                    <flux:dropdown position="bottom" align="end">
                        <flux:button size="xs" variant="ghost" icon="ellipsis-vertical" />
                        <flux:menu>
                            <flux:menu.item icon="arrow-down-tray" wire:click="download({{ $document->id }})">
                                Descargar
                            </flux:menu.item>
                            <flux:menu.separator />
                            <flux:menu.item icon="trash" variant="danger" wire:click="delete({{ $document->id }})"
                                wire:confirm="¿Eliminar el documento «{{ $document->filename }}»?">
                                Eliminar
                            </flux:menu.item>
                        </flux:menu>
                    </flux:dropdown>
                </div>
            @empty
                <div
                    class="flex flex-col items-center gap-2 rounded-lg border border-dashed border-zinc-300 px-6 py-10 text-center dark:border-zinc-600">
                    <flux:icon name="paper-clip" class="size-6 text-zinc-400" />
                    <flux:heading size="sm">Sin anexos</flux:heading>
                    <flux:text size="sm">Importa actas, fotografías o informes que respalden la actividad.</flux:text>
                </div>
            @endforelse
        </div>

        @if ($documents->hasPages())
            <flux:pagination :paginator="$documents" />
        @endif
    </div>
</flux:modal>

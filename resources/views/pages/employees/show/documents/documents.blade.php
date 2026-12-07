@php
    $documents = $this->data;
@endphp

<section class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 px-5 py-4 dark:border-zinc-800">
        <div>
            <flux:heading size="sm">Documentos</flux:heading>
            <flux:subheading size="sm">
                {{ $documents->total() }} {{ $documents->total() === 1 ? 'documento' : 'documentos' }}
            </flux:subheading>
        </div>
        <flux:modal.trigger name="document-store">
            <flux:button size="sm" variant="primary" icon="arrow-up-tray">Subir documento</flux:button>
        </flux:modal.trigger>
    </div>

    <div class="px-5">
        <flux:table :paginate="$documents">
            <flux:table.columns>
                <flux:table.column>Documento</flux:table.column>
                <flux:table.column>Firma</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($documents as $document)
                    <flux:table.row :key="$document->id">
                        <flux:table.cell>
                            <div class="flex items-center gap-3">
                                <flux:icon name="document-text" class="size-5 shrink-0 text-rose-500" />
                                <div class="min-w-0">
                                    <div class="max-w-64 truncate font-medium text-zinc-800 dark:text-white"
                                        title="{{ $document->filename }}">
                                        {{ $document->filename }}
                                    </div>
                                    <div class="text-xs tabular-nums text-zinc-500">
                                        {{ $document->created_at->translatedFormat('d M Y · H:i') }}
                                    </div>
                                </div>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex items-center gap-1">
                                <span class="font-mono text-xs text-zinc-500">
                                    {{ Illuminate\Support\Str::substr($document->sha256, 0, 16) }}…
                                </span>
                                <flux:tooltip content="Copiar firma">
                                    <flux:button x-data="{ copied: false }"
                                        x-on:click="navigator.clipboard.writeText(@js($document->sha256)); copied = true; setTimeout(() => copied = false, 1500)"
                                        x-bind:class="copied && 'text-emerald-600!'"
                                        size="xs" variant="ghost" icon="document-duplicate" inset="top bottom" />
                                </flux:tooltip>
                            </div>
                        </flux:table.cell>
                        <flux:table.cell>
                            <div class="flex justify-end">
                                <flux:tooltip content="Descargar">
                                    <flux:button wire:click="download({{ $document->id }})" size="xs"
                                        variant="ghost" icon="arrow-down-tray" inset="top bottom" />
                                </flux:tooltip>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <x-empty-state.row :colspan="3" icon="document-text"
                        title="Aún no hay documentos"
                        description="Usa «Subir documento» para agregar el primero." />
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</section>

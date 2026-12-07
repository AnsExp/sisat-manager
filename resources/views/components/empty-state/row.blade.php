{{-- Estado vacío como fila de <flux:table> que ocupa todas las columnas. --}}
@props([
    'colspan',
    'icon' => 'inbox',
    'title',
    'description' => null,
])

<flux:table.row>
    <flux:table.cell :colspan="$colspan" class="whitespace-normal">
        <x-empty-state :icon="$icon" :title="$title" :description="$description" {{ $attributes }}>
            {{ $slot }}
        </x-empty-state>
    </flux:table.cell>
</flux:table.row>

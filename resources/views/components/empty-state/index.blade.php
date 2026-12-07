{{--
    Estado vacío: indica al usuario que aún no hay datos y cómo empezar a registrarlos.
    Dentro de una <flux:table> usa <x-empty-state.row :colspan="n" ... />.
--}}
@props([
    'icon' => 'inbox',
    'title',
    'description' => null,
])

<div {{ $attributes->class('flex min-h-48 flex-col items-center justify-center gap-3 px-6 py-10 text-center') }}>
    <div class="flex size-11 items-center justify-center rounded-full bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
        <flux:icon :name="$icon" class="size-5" />
    </div>
    <div>
        <flux:heading size="sm">{{ $title }}</flux:heading>
        @if ($description)
            <flux:subheading size="sm" class="max-w-md">{{ $description }}</flux:subheading>
        @endif
    </div>
    {{ $slot }}
</div>

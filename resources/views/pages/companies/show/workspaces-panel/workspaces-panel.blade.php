@php
    /**
     * @var App\Models\Company $company
     */
@endphp
<div>
    <flux:navlist>
        @foreach ($company->workspaces()->orderBy('name')->get() as $workspace)
            {{-- Grupo desplegable propio: el de Flux no anima la apertura --}}
            <div x-data="{ open: false }" wire:key="workspace-{{ $workspace->id }}">
                <button type="button" x-on:click="open = !open"
                    class="mb-[2px] flex h-10 w-full items-center rounded-lg text-zinc-500 hover:bg-zinc-800/5 hover:text-zinc-800 lg:h-8 dark:text-white/80 dark:hover:bg-white/[7%] dark:hover:text-white">
                    <div class="ps-3 pe-4">
                        <flux:icon.chevron-right class="size-3! transition-transform duration-200"
                            x-bind:class="open && 'rotate-90'" />
                    </div>
                    <span class="text-sm font-medium leading-none">{{ $workspace->name }}</span>
                </button>

                <div x-show="open" x-collapse.duration.250ms style="display: none">
                    <div class="relative space-y-[2px] ps-7">
                        <div class="absolute inset-y-[3px] start-0 ms-4 w-px bg-zinc-200 dark:bg-white/30"></div>

                        @foreach ($workspace->positions as $position)
                            <flux:navlist.item wire:click="$dispatch('delimit-data', { filter: 'position', value: {{ $position->id }} })"
                                badge="{{ $position->employees()->count() }}">
                                {{ $position->name }}
                            </flux:navlist.item>
                        @endforeach
                        <flux:navlist.item wire:click="$dispatch('delimit-data', { filter: 'workspace', value: {{ $workspace->id }} })"
                            badge="{{ $workspace->employees()->count() }}">
                            Todos
                        </flux:navlist.item>
                    </div>
                </div>
            </div>
        @endforeach
        <flux:navlist.item wire:click="$dispatch('delimit-data', { filter: 'company', value: {{ $company->id }} })"
            badge="{{ $company->employees()->count() }}">
            Todos
        </flux:navlist.item>
    </flux:navlist>
</div>

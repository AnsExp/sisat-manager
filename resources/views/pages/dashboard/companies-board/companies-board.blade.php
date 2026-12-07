@php
    $companies = $this->companies;
@endphp

<div>
    @if ($companies->isEmpty())
        <div class="rounded-xl border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <x-empty-state icon="building-office-2" title="Aún no hay empresas"
                description="Registra la primera empresa para empezar a trabajar con ella.">
                <flux:button size="sm" variant="primary" icon="plus" :href="route('companies.index')" wire:navigate>
                    Ir a Empresas
                </flux:button>
            </x-empty-state>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($companies as $company)
                <a href="{{ route('companies.show', $company) }}" wire:navigate wire:key="company-{{ $company->id }}"
                    class="group flex items-start gap-3 rounded-xl border border-zinc-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-zinc-300 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 dark:border-zinc-800 dark:bg-zinc-900 dark:hover:border-zinc-700">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                        <flux:icon name="building-office-2" variant="mini" />
                    </div>
                    <div class="min-w-0 flex-1 space-y-1">
                        <div class="line-clamp-2 font-medium text-zinc-800 dark:text-white">{{ $company->name }}</div>
                        <div class="font-mono text-xs text-zinc-500 dark:text-zinc-400">CIIU {{ $company->ciiu->code }}</div>
                    </div>
                    <flux:icon name="arrow-up-right" variant="micro"
                        class="mt-1 shrink-0 text-zinc-300 opacity-0 transition group-hover:opacity-100 dark:text-zinc-600" />
                </a>
            @endforeach
        </div>
    @endif
</div>

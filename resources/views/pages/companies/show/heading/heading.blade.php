<flux:card class="h-full" body="inset" variant="outline">
    <flux:card.body>
        <div class="flex h-full flex-col justify-between gap-5">
            <div class="space-y-2">
                <flux:heading size="xl" level="1" class="break-words">{{ $company->name }}</flux:heading>
                <flux:text class="text-zinc-600 dark:text-zinc-400">{{ $company->ciiu->description }}</flux:text>
            </div>

            <div class="grid grid-cols-2 gap-x-6 gap-y-4 sm:grid-cols-4">
                <div class="space-y-1">
                    <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">RUC</flux:text>
                    <flux:text class="font-medium tabular-nums">{{ $company->ruc }}</flux:text>
                </div>
                <div class="space-y-1">
                    <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">Personal</flux:text>
                    <flux:text class="font-medium tabular-nums">{{ $company->employees()->count() }} empleados</flux:text>
                </div>
                <div class="space-y-1">
                    <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">CIIU</flux:text>
                    <flux:text class="font-medium tabular-nums">{{ $company->ciiu->code }}</flux:text>
                </div>
                <div class="space-y-1">
                    <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">Riesgo</flux:text>
                    <flux:text class="font-medium">{{ $company->ciiu->level->label() }}</flux:text>
                </div>
            </div>
        </div>
    </flux:card.body>
</flux:card>
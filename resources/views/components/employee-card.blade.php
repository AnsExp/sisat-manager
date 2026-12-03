@props(['employee'])

@php
    use Illuminate\Support\Str;

    /**
     * @var App\Models\Employee $employee
     */
    $fullName = collect([
        $employee->first_name,
        $employee->second_first_name,
        $employee->last_name,
        $employee->second_last_name,
    ])->filter()->join(' ');

    $initials = Str::upper(Str::substr($employee->first_name, 0, 1) . Str::substr($employee->last_name, 0, 1));
@endphp

<div {{ $attributes->class('flex items-center gap-4 rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-800/50') }}>
    <flux:avatar size="lg" color="auto" :name="$fullName" :initials="$initials" />
    <div class="min-w-0 space-y-1">
        <p class="truncate text-lg font-semibold text-zinc-800 dark:text-white">{{ $fullName }}</p>
        <div class="flex flex-wrap items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
            <span class="font-mono">C.I. {{ $employee->id_card }}</span>
            @if ($employee->position)
                <span>&middot;</span>
                <span>{{ $employee->position->name }}</span>
            @endif
            @if ($employee->workspace)
                <flux:badge size="sm" color="zinc">{{ $employee->workspace->name }}</flux:badge>
            @endif
        </div>
    </div>
</div>

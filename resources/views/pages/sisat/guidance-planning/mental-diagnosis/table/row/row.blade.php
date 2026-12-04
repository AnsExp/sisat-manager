@php
    /**
     * @var App\Models\Employee $employee
     */
@endphp

<flux:table.row>
    <flux:table.cell>
        {{ $employee->first_name }}
        {{ $employee->last_name }}
    </flux:table.cell>
    <flux:table.cell>
        {{ $employee->workspace->name }}
    </flux:table.cell>
    <flux:table.cell>
        {{ $employee->position->name }}
    </flux:table.cell>
    <flux:table.cell>
        <div class="flex gap-2 justify-end">
            <flux:button wire:click="$dispatch('document-list',{employeeId:{{ $employee->id }}})" variant="ghost"
                size="xs" icon="list-bullet" />
            <flux:button wire:click="$dispatch('document-store',{employeeId:{{ $employee->id }}})" variant="ghost"
                size="xs" icon="arrow-up-tray" />
        </div>
    </flux:table.cell>
</flux:table.row>
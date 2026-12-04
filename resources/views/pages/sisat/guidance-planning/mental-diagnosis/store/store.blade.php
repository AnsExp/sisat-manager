@php
    use App\Enums\EvaluationType;

    /**
     * @var App\Models\Employee|null $employee
     */
@endphp

<div>
    <flux:modal name="document-store" class="md:w-xl">
        <form class="space-y-4" wire:submit.prevent="submit">
            <flux:heading size="lg">Subir documento de diagnostico mental</flux:heading>

            @if ($employee)
                <x-employee-card :employee="$employee" />

                <flux:callout variant="warning" icon="exclamation-triangle">
                    <flux:callout.text>
                        Verifique que el documento corresponde a
                        <span class="font-semibold">{{ $employee->first_name }} {{ $employee->last_name }}</span>
                        (C.I. {{ $employee->id_card }}) antes de guardarlo.
                    </flux:callout.text>
                </flux:callout>
            @endif

            <flux:select label="Tipo de examen" wire:model="type">
                <flux:select.option value>Seleccione una opcion...</flux:select.option>
                @foreach (EvaluationType::cases() as $type)
                    <flux:select.option value="{{ $type->value }}">{{ $type->label() }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:input type="file" wire:model="document" label="Documento" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" type="submit">
                    Guardar para {{ $employee?->first_name }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>

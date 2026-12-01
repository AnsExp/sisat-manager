@use('Illuminate\Support\Carbon')

<div>
    <flux:modal name="program-board-store" class="md:w-104">
        <form class="space-y-4" wire:submit.prevent="submit">
            <flux:heading>Programar actividad · {{ $year }}</flux:heading>
            <flux:separator />

            <flux:input label="Actividad" wire:model="name" list="program-board-suggestions"
                placeholder="Escriba o elija una sugerencia" />
            <datalist id="program-board-suggestions">
                @foreach ($this->config['suggestions'] as $suggestion)
                    <option value="{{ $suggestion }}"></option>
                @endforeach
            </datalist>

            <flux:select label="Mes" wire:model="month">
                <flux:select.option value="">Seleccione una opcion...</flux:select.option>
                @foreach (range(1, 12) as $number)
                    <flux:select.option :value="$number">{{ Str::ucfirst(Carbon::create($year, $number)->translatedFormat('F')) }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input label="Convocados" type="number" min="1" wire:model="invited" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Programar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>

{{--
    Resumen de un tablero de pasos: total de ítems y cuántos alcanzaron cada paso
    (acumulado), con su porcentaje sobre el total.

    <x-items-step.summary :steps="MiEnum::class" :totals="$this->totals" label="Puestos" />

    $totals es el resultado de App\Support\StepChecklist::totals().
--}}
@props(['steps', 'totals', 'label' => 'Ítems'])

<div {{ $attributes->class('flex flex-wrap gap-6 text-sm') }}>
    <div>
        <span class="text-zinc-500 dark:text-zinc-400">{{ $label }}</span>
        <span class="font-semibold">{{ $totals['items'] }}</span>
    </div>

    @foreach ($steps::cases() as $step)
        <div>
            <span class="text-zinc-500 dark:text-zinc-400">{{ $step->pluralLabel() }}</span>
            <span class="font-semibold">{{ $totals['steps'][$step->value] }}</span>
            @if ($totals['items'] > 0)
                <span class="text-xs text-zinc-500">({{ round($totals['steps'][$step->value] / $totals['items'] * 100) }} %)</span>
            @endif
        </div>
    @endforeach
</div>

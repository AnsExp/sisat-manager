@php
    use App\Enums\EvaluationType;
    use Illuminate\Support\Str;

    /**
     * @var App\Models\Company $company
     * @var App\Models\SisatResult $result
     */
    $documents = $this->data;
@endphp

<div>
    <flux:modal name="document-list" class="md:w-3xl">
        <div class="space-y-4">
            <flux:heading size="lg">Historial de documentos de diagnostico mental</flux:heading>

            @if ($employee)
                <x-employee-card :employee="$employee" />
            @endif

            <flux:separator />
            <flux:table :paginate="$documents">
                <flux:table.columns>
                    <flux:table.column>Fecha</flux:table.column>
                    <flux:table.column>Tipo de examen</flux:table.column>
                    <flux:table.column>Archivo</flux:table.column>
                    <flux:table.column>Firma de seguridad</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($documents as $result)
                        @php
                            $evaluation = $result->results['evaluation'] ?? [];
                            $type = EvaluationType::tryFrom($evaluation['type'] ?? '');
                        @endphp
                        <flux:table.row :key="$result->id">
                            <flux:table.cell>
                                {{ $result->created_at?->format('d/m/Y H:i') }}
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm">{{ $type?->label() ?? 'Sin especificar' }}</flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>
                                {{ Str::limit($evaluation['filename'] ?? '-', 30) }}
                            </flux:table.cell>
                            <flux:table.cell>
                                <p class="font-mono" title="{{ $evaluation['sha256'] ?? '' }}">
                                    {{ Str::limit($evaluation['sha256'] ?? '-', 16) }}
                                </p>
                            </flux:table.cell>
                            <flux:table.cell>
                                <div class="flex gap-2 justify-end">
                                    <flux:button wire:click="download({{ $result->id }})" variant="ghost" size="xs"
                                        icon="arrow-down-tray" />
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="5" class="text-center">
                                El trabajador no tiene documentos registrados.
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </flux:modal>
</div>
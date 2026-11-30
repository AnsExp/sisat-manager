<?php

use Flux\Flux;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Formulario en modal para agregar ítems.
 *
 * Modo simple (sin slot): muestra un input de texto, valida `name` aquí mismo
 * y emite el evento `item-stored` con el nombre para que el padre lo guarde.
 *
 * Modo extendido (con slot): los campos del slot pertenecen al componente
 * padre (en Livewire 4 el contenido de un slot se enlaza al padre), así que
 * las reglas y el guardado viven en el padre. El formulario llama al método
 * del padre indicado en `submit` (por defecto `store`), y ese método debe
 * validar y cerrar el modal con Flux::modal($modal)->close().
 */
new class extends Component
{
    #[Locked]
    public string $addText = '';

    #[Locked]
    public string $modal = '';

    #[Locked]
    public string $submit = 'store';

    public string $name = '';

    public function mount(string $addText = 'Agregar ítem', string $modal = 'add-item-store', string $submit = 'store')
    {
        $this->addText = $addText;
        $this->modal = $modal;
        $this->submit = $submit;
    }

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Guardado del modo simple.
     */
    public function save()
    {
        $this->validate();
        $this->dispatch('item-stored', name: $this->name);
        $this->reset('name');
        Log::info('comportamiento por defecto');
        Flux::modal($this->modal)->close();
    }
};

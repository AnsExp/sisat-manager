<?php

use App\Models\SisatResult;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Mapeo de procesos de la actividad laboral y métodos de trabajo (literal 1.a).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    public SisatResult $result;

    #[On('update-row-{result.id}')]
    public function updateRow() {}

    public function download()
    {
        return download($this->result->results['process_map']['path'], $this->result->results['process_map']['filename']);
    }
};

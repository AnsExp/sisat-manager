<?php

use App\Models\Company;
use App\Models\SisatActivity;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/**
 * Mapeo de procesos de la actividad laboral y métodos de trabajo (literal 1.a).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    public string $name = '';

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
        ];
    }

    public function submit()
    {
        $this->validate();

        DB::transaction(function () {

            $this->activity->results()->create([
                'company_id' => $this->company->id,
                'results' => [
                    'name' => $this->name,
                    'process_map' => null,
                ],
            ]);

            Flux::toast('Se ha creado un nuevo proceso: '.$this->name);
            Flux::modal('process-mapping')->close();
            $this->dispatch('process-mapping-update');

            $this->reset('name');
        });
    }
};

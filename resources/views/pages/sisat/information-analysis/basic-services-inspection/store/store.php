<?php

use App\Models\Company;
use App\Models\SisatActivity;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/**
 * exposición similar (2.3.b, exposure_groups_identification).
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    public string $name = '';

    public string $start = '';

    public function mount(Company $company, SisatActivity $activity): void
    {
        $this->company = $company;
        $this->activity = $activity;
        $this->start = now()->format('Y-m');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'start' => ['required', 'date_format:Y-m'],
        ];
    }

    public function submit(): void
    {
        $this->validate();

        DB::transaction(function () {
            $this->activity
                ->results()
                ->create([
                    'company_id' => $this->company->id,
                    'results' => [
                        'item' => [
                            'name' => $this->name,
                            'start' => $this->start,
                        ],
                        'schedule' => [
                            //
                            // Ejemplo de cómo se podría estructurar el horario de inspección:
                            //
                            // 'timestamp' => '2024-06-01 10:00:00',
                            // 'status' => 'according' | 'not_according',
                            // 'details' => 'Detalles de la inspección',
                            // 'evidences' => [
                            //     [
                            //         'path' => 'app/public/evidences/evidence1.jpg',
                            //         'filename' => 'evidence1.jpg',
                            //         'sha256' => 'abc123def456ghi789jkl012mno345pqr678stu901vwx234yz567890abc123de',
                            //     ],
                            // ],
                        ],
                    ],
                ]);

            $this->reset('name');
            $this->start = now()->format('Y-m');
            $this->dispatch('inspection-stored');

            Flux::modal('inspection-store')->close();
            Flux::toast('Se ha registrado la inspección correctamente.');
        });
    }
};

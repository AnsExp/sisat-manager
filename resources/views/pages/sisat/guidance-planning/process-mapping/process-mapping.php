<?php

use App\Enums\ProcessMappingStep;
use App\Livewire\Concerns\StepBoardPage;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Mapeo de procesos de la actividad laboral y métodos de trabajo (literal 1.a).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return ProcessMappingStep::class;
    }

    public function export(): StreamedResponse
    {
        $pdf = Pdf::loadView('documents.activities.process-mapping')
            ->setPaper('a4', 'portrait');

        return response()->streamDownload(
            fn () => print ($pdf->output()),
            'mapeo-procesos.pdf',
            ['Content-Type' => 'application/pdf'],
        );

        return download_pdf('documents.activities.process-mapping');
    }
};

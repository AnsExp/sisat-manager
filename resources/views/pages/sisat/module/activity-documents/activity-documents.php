<?php

use App\Models\Company;
use App\Models\SisatActivity;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Documentos generales de la actividad: evidencias o anexos que no entran en el cálculo del avance.
 *
 * TODO: por ahora los datos son estáticos y viven solo en memoria; falta conectar el modelo y el almacenamiento.
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    public int $documentsCount = 0;

    #[On("upload-documents")]
    public function documentsCount()
    {
        $this->documentsCount = $this->activity
            ->documents()
            ->where('key', sprintf('%s-%s-%s',
                $this->company->slug,
                $this->activity->module->slug,
                $this->activity->slug,
            ))
            ->count();
    }

    public function documentExists()
    {
        $slug = str_replace('_', '-', $this->activity->slug);

        return View::exists("documents.activities.{$this->activity->module->slug}.{$slug}");
    }

    public function downloadActivityDocument()
    {
        $slug = str_replace('_', '-', $this->activity->slug);
        if (View::exists("documents.activities.{$this->activity->module->slug}.{$slug}")) {
            return download_pdf("documents.activities.{$this->activity->module->slug}.{$slug}", [
                'company' => $this->company,
                'module' => $this->module,
                'activity' => $this->activity,
            ], "{$this->company->slug}-[{$this->activity->slug}].pdf");
        }
    }
};

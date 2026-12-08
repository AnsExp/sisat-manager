<?php

use App\Models\Company;
use App\Models\Document;
use App\Models\SisatActivity;
use Flux\Flux;
use Livewire\Attributes\Computed;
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

    #[Computed]
    public function data()
    {
        return $this->documents()->paginate(10);
    }

    /**
     * Documentos de esta actividad para esta empresa.
     */
    private function documents()
    {
        return $this->activity
            ->documents()
            ->where('key', sprintf('%s-%s-%s',
                $this->company->slug,
                $this->activity->module->slug,
                $this->activity->slug,
            ));
    }

    public function download(int $id)
    {
        /** @var Document $document */
        $document = $this->documents()->findOrFail($id);
        $storage = storage();

        if (! $storage->exists($document->filepath)) {
            Flux::toast(variant: 'danger', text: 'El archivo no se encuentra en el almacenamiento.');

            return;
        }

        return download($document->filepath, $document->filename);
    }

    public function delete(int $id)
    {
        Document::find($id)->delete();
    }

    /**
     * Icono y color según el tipo de archivo.
     *
     * @return array{icon: string, class: string}
     */
    public function fileStyle(string $extension): array
    {
        return match ($extension) {
            'pdf' => ['icon' => 'document-text', 'class' => 'bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400'],
            'doc', 'docx' => ['icon' => 'document-text', 'class' => 'bg-sky-50 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400'],
            'xls', 'xlsx' => ['icon' => 'table-cells', 'class' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400'],
            'jpg', 'jpeg', 'png' => ['icon' => 'photo', 'class' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400'],
            default => ['icon' => 'document', 'class' => 'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400'],
        };
    }
};

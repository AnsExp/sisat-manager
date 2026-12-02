<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use Illuminate\Support\Facades\View;
use Livewire\Component;

new class extends Component
{
    public Company $company;

    public SisatModule $module;

    public SisatActivity $activity;

    public function render()
    {
        if (! $this->module->activities()->whereKey($this->activity->getKey())->exists()) {
            abort(403, 'La actividad no esta asociada al modulo SISAT indicado.');
        }

        $moduleSegment = str_replace('_', '-', $this->module->slug);
        $activitySegment = str_replace('_', '-', $this->activity->slug);

        $data = [
            'module' => $this->module,
            'company' => $this->company,
            'activity' => $this->activity,
            'livewire' => 'pages::sisat.default-module',
        ];

        if (View::exists("pages.sisat.{$moduleSegment}.{$activitySegment}.companies.{$this->company->slug}.{$this->company->slug}")) {
            $data['livewire'] = "pages::sisat.{$moduleSegment}.{$activitySegment}.companies.{$this->company->slug}";
        } elseif (View::exists("pages.sisat.{$moduleSegment}.{$activitySegment}.{$activitySegment}")) {
            $data['livewire'] = "pages::sisat.{$moduleSegment}.{$activitySegment}";
        }

        return view('pages.sisat.module.module', $data)
            ->title($this->company->name);
    }

    public function documentExists()
    {
        return true;
        $slug = str_replace('_', '-', $this->activity->slug);

        return View::exists("documents.activities.{$slug}");
    }

    public function downloadActivityDocument()
    {
        return download_pdf('documents.activities.process-mapping', [
            'company' => $this->company,
            'module' => $this->module,
            'activity' => $this->activity,
        ], "{$this->company->slug}-[{$this->activity->slug}].pdf");
        $slug = str_replace('_', '-', $this->activity->slug);
        if (View::exists("documents.activities.{$slug}")) {
            return download_pdf("documents.activities.{$slug}", [
                'company' => $this->company,
                'module' => $this->module,
                'activity' => $this->activity,
            ], "{$this->company->slug}-[{$this->activity->slug}].pdf");
        }
    }
};

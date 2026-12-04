<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public Company $company;

    public SisatActivity $activity;

    public string $steps;

    public ?string $step = null;

    public ?SisatResult $result = null;

    public ?TemporaryUploadedFile $file = null;

    protected function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:2048'],
            'step' => ['required', 'string', Rule::enum($this->steps)],
        ];
    }

    #[On('document-store')]
    public function documentStore(int $idResult)
    {
        $this->result = SisatResult::find($idResult);
        Flux::modal('step-document-store')->show();
    }

    public function steps()
    {
        return $this->steps::cases();
    }

    public function store()
    {
        $this->validate();

        DB::transaction(function () {

            $sha256 = sha256($this->file->getContent());
            $path = sprintf(
                '%s/%s/%s.%s',
                $this->activity->module->slug,
                $this->activity->slug,
                $sha256,
                $this->file->getClientOriginalExtension(),
            );

            $storage = storage();
            $storage->put($path, $this->file->getContent());

            $results = $this->result->results;

            $evideces = $results['evidences'] ?? [];

            $evideces[] = [
                'path' => $path,
                'sha256' => $sha256,
                'step' => $this->step,
                'filename' => $this->file->getClientOriginalName(),
            ];

            $results['evidences'] = $evideces;

            $this->result->results = $results;

            $this->result->save();

            $this->reset('step', 'file');
            Flux::modal('step-document-store')->close();
            Flux::toast('Se ha guardado la evidencia');
        });
    }
};

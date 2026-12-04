<?php

use App\Enums\EvaluationType;
use App\Models\Employee;
use App\Models\SisatActivity;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public ?Employee $employee = null;

    public ?string $type = null;

    public ?TemporaryUploadedFile $document = null;

    public SisatActivity $activity;

    public function mount(SisatActivity $activity)
    {
        $this->activity = $activity;
    }

    #[On('document-store')]
    public function documentStore(int $employeeId)
    {
        $this->reset('type', 'document');
        $this->resetValidation();
        $this->employee = Employee::find($employeeId);
        Flux::modal('document-store')->show();
    }

    protected function rules()
    {
        return [
            'type' => ['required', 'string', Rule::enum(EvaluationType::class)],
            'document' => ['required', 'file', 'max:2048'],
        ];
    }

    public function submit()
    {
        $this->validate();

        DB::transaction(function () {

            $sha256 = sha256($this->document->getContent());
            $filename = $this->document->getClientOriginalName();
            $path = sprintf(
                '%s/%s/%s.%s',
                $this->activity->module->slug,
                $this->activity->slug,
                $sha256,
                $this->document->getClientOriginalExtension(),
            );
            $storage = Storage::disk('local');
            $storage->put($path, $this->document->getContent());
            $this->document = null;
            $this->activity->results()->create([
                'company_id' => $this->employee->company_id,
                'results' => [
                    'employee' => [
                        'id' => $this->employee->id,
                    ],
                    'evaluation' => [
                        'path' => $path,
                        'filename' => $filename,
                        'sha256' => $sha256,
                        'type' => $this->type,
                    ],
                ],
            ]);

            $this->dispatch('upload-document');
            Flux::modal('document-store')->close();

        });
    }
};

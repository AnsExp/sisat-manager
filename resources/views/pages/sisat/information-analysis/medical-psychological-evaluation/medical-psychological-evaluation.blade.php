<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <livewire:boards.workers.board :company="$company" :activity="$activity" />
</div>

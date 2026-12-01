<?php

use App\Models\SisatActivity;
use Illuminate\Database\Migrations\Migration;

/**
 * El mapeo de procesos (1.a) pasa a ser un tablero de pasos (items-step).
 * Los procesos guardados como ['name' => …, 'map' => […]] pasan al formato
 * ['item' => ['name' => …], 'status' => …, 'stages' => […], 'map' => […]].
 * Si el proceso ya tenía su mapa subido, el paso «Mapa de proceso» queda marcado.
 */
return new class extends Migration
{
    public function up(): void
    {
        $activity = SisatActivity::firstWhere('slug', 'process_mapping');

        foreach ($activity?->results ?? [] as $result) {
            $results = $result->results ?? [];

            if (isset($results['item']) || ! isset($results['name'])) {
                continue;
            }

            $hasMap = ! empty($results['map']['path']);

            $result->results = [
                'item' => ['name' => $results['name']],
                'status' => $hasMap ? 'map' : null,
                'stages' => $hasMap ? ['map' => ['at' => $result->updated_at?->toIso8601String(), 'user_id' => null]] : [],
                'map' => $results['map'] ?? null,
            ];
            $result->save();
        }
    }

    public function down(): void
    {
        $activity = SisatActivity::firstWhere('slug', 'process_mapping');

        foreach ($activity?->results ?? [] as $result) {
            $results = $result->results ?? [];

            if (! isset($results['item']['name'])) {
                continue;
            }

            $result->results = [
                'name' => $results['item']['name'],
                'map' => $results['map'] ?? ['path' => null, 'sha256' => null],
            ];
            $result->save();
        }
    }
};

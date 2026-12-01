<?php

namespace App\Support\Boards;

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

/**
 * Acceso a la configuración de los tableros genéricos (config/sisat_boards.php)
 * y utilidades comunes a todos los patrones.
 */
final class Board
{
    public static function has(SisatActivity $activity): bool
    {
        return config("sisat_boards.{$activity->slug}") !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public static function config(SisatActivity $activity, ?string $pattern = null): array
    {
        $config = config("sisat_boards.{$activity->slug}");

        if ($config === null || ($pattern !== null && $config['pattern'] !== $pattern)) {
            throw new InvalidArgumentException("La actividad {$activity->slug} no tiene un tablero «{$pattern}» en config/sisat_boards.php.");
        }

        return $config;
    }

    /**
     * Registros de la actividad para la empresa.
     *
     * @return Collection<int, SisatResult>
     */
    public static function records(SisatActivity $activity, Company $company): Collection
    {
        return $activity->results()->where('company_id', $company->id)->get();
    }

    /**
     * Busca un registro de la actividad y la empresa, o null si no les pertenece.
     */
    public static function find(SisatActivity $activity, Company $company, ?int $id): ?SisatResult
    {
        return $id ? $activity->results()->where('company_id', $company->id)->find($id) : null;
    }

    /**
     * Firma de quién y cuándo hizo algo: ['at' => ISO8601, 'user_id' => …].
     *
     * @return array{at: string, user_id: int|null}
     */
    public static function stamp(): array
    {
        return ['at' => now()->toIso8601String(), 'user_id' => auth()->id()];
    }

    /**
     * Guarda una evidencia PDF y devuelve los datos que quedan en el registro.
     *
     * @return array{path: string, name: string, sha256: string}|null
     */
    public static function storeDocument(?UploadedFile $file, SisatActivity $activity, Company $company, string $prefix): ?array
    {
        if (! $file) {
            return null;
        }

        $content = $file->getContent();
        $path = sprintf('%s/%s/%s/%s-%s.pdf', $activity->module->slug, $activity->slug, $company->slug, $prefix, uniqid());

        Storage::disk('local')->put($path, $content);

        return [
            'path' => $path,
            'name' => $file->getClientOriginalName(),
            'sha256' => hash('sha256', $content),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Etapas ordenadas (patrón cases): ['clave' => 'Etiqueta', …]
    |--------------------------------------------------------------------------
    */

    /**
     * @param  array<string, string>  $stages
     */
    public static function stageIndex(array $stages, ?string $stage): ?int
    {
        $index = array_search($stage, array_keys($stages), true);

        return $index === false ? null : $index;
    }

    /**
     * @param  array<string, string>  $stages
     */
    public static function nextStage(array $stages, ?string $stage): ?string
    {
        $index = self::stageIndex($stages, $stage);

        return $index === null ? null : (array_keys($stages)[$index + 1] ?? null);
    }

    /**
     * Indica si un registro en $current ya pasó por $stage.
     *
     * @param  array<string, string>  $stages
     */
    public static function hasReached(array $stages, ?string $current, string $stage): bool
    {
        $currentIndex = self::stageIndex($stages, $current);

        return $currentIndex !== null && $currentIndex >= self::stageIndex($stages, $stage);
    }
}

<?php

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Helpers generales
|--------------------------------------------------------------------------
|
| Funciones globales de uso general que no pertenecen a ningún módulo
| específico. Se cargan automáticamente vía la sección "autoload.files"
| de composer.json.
|
| Cada función va protegida con function_exists() para no colisionar con
| helpers de Laravel o de paquetes de terceros.
|
*/

if (! function_exists('storage')) {
    function storage()
    {
        return Storage::disk('local');
    }
}

if (! function_exists('slugify')) {
    /**
     * Genera un slug URL-friendly a partir de una cadena de texto.
     *
     * Translitera acentos y caracteres especiales a ASCII
     * ("Investigación Epidemiológica" → "investigacion-epidemiologica").
     */
    function slugify(string $text, string $separator = '-'): string
    {
        return Str::slug($text, $separator);
    }
}

if (! function_exists('sha256')) {
    /**
     * Devuelve el hash SHA-256 (hexadecimal, 64 caracteres) de una cadena.
     */
    function sha256(string $text): string
    {
        return hash('sha256', $text);
    }
}

if (! function_exists('download_pdf')) {
    function download_pdf(string $view, array $data = [], ?string $filename = null)
    {
        $paper = $data['paper'] ?? 'a4';
        $orientation = $data['orientation'] ?? 'portrait';

        return response()->streamDownload(
            fn () => print (Pdf::loadView($view, $data)
                ->setPaper($paper, $orientation)
                ->output()),
            $filename ?? 'document.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }
}

if (! function_exists('download')) {
    function download(string $path, ?string $filename = null)
    {
        $storage = storage();

        return response()->streamDownload(
            fn () => print ($storage->get($path)),
            $filename ?? basename($path),
        );
    }
}

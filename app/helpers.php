<?php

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

use Illuminate\Support\Str;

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

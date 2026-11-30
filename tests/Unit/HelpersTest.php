<?php

test('slugify genera un slug ascii en minúsculas', function () {
    expect(slugify('Investigación Epidemiológica Ocupacional'))
        ->toBe('investigacion-epidemiologica-ocupacional');

    expect(slugify('  Año 2026: ¡Señal!  ', '_'))->toBe('ano_2026_senal');
});

test('sha256 devuelve el hash hexadecimal de la cadena', function () {
    expect(sha256('sisat'))->toBe(hash('sha256', 'sisat'))
        ->and(sha256(''))->toBe('e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855');
});

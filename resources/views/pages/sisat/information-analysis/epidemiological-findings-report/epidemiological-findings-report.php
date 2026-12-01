<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Informe epidemiológico de hallazgos y resultados de las evaluaciones de salud al empleador (literal 2.3.h).
 * Tablero genérico «report»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

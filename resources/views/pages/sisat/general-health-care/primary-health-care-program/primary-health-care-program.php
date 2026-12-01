<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Programa de atención primaria en salud según las necesidades del lugar de trabajo (literal 8.c).
 * Tablero genérico «cases»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Plan de acción ante una emergencia, atención prehospitalaria y evacuación médica (literal 6.c).
 * Tablero genérico «document»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

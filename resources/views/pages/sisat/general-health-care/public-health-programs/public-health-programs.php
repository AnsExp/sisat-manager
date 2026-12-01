<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Programas de salud pública vigentes aplicables a los lugares o centros de trabajo (literal 8.b).
 * Tablero genérico «program»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

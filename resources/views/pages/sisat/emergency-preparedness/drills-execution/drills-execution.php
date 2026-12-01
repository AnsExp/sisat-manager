<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Ejecución de simulacros (mínimo una vez al año) (literal 6.g).
 * Tablero genérico «program»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

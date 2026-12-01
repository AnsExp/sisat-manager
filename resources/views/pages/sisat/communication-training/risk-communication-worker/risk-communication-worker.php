<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Comunicación al trabajador sobre los posibles efectos en la salud de los riesgos de su puesto (literal 3.a).
 * Tablero genérico «workers»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

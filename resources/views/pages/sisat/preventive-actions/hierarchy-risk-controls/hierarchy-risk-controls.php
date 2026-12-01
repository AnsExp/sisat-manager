<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Control de riesgos laborales según la jerarquía de controles (literal 4.a).
 * Tablero genérico «controls»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

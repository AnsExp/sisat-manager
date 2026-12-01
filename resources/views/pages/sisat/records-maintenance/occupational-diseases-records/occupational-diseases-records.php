<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Registro de presuntas enfermedades profesionales y EP calificadas (literal 9.d).
 * Tablero genérico «cases»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

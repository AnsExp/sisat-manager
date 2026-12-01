<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Registro de presuntos accidentes de trabajo y AT calificados (literal 9.e).
 * Tablero genérico «cases»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

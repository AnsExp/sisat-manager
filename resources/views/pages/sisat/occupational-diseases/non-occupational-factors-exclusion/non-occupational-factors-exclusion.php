<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Exclusión de factores no ocupacionales como posibles causas de enfermedades profesionales (literal 7.c).
 * Tablero genérico «cases»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

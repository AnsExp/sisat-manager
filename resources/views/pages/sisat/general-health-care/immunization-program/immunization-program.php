<?php

use App\Livewire\Concerns\SisatActivityPage;
use Livewire\Component;

/**
 * Programa de inmunizaciones en coordinación con la Autoridad Sanitaria Nacional (literal 8.a).
 * Tablero genérico «workers»; su configuración está en config/sisat_boards.php.
 */
new class extends Component
{
    use SisatActivityPage;
};

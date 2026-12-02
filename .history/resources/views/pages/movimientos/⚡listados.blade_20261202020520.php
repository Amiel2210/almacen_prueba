<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    @can('registrar-movimiento')
    @livewire('movimientos-form')
    @endcan
    @livewire('movimientos-index')
</div>

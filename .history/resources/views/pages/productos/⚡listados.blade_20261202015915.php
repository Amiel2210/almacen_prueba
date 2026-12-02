<?php

use Livewire\Component;
use App\Models\Producto;
use Livewire\Attributes\Computed;


new class extends Component
{
};
?>


<div>

    @can('es-admin')
    @livewire('productos-form')
    @endcan
    @livewire('productos-index')
    
</div>



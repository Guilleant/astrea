<?php

namespace App\Livewire\Componentes\Publica;

use Livewire\Component;
use Livewire\Attributes\Layout;

class CiudadesComponent extends Component
{


    public function mount()
    {
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.ciudades');
    }
}

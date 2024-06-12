<?php

namespace App\Livewire\Componentes\Publica;

use Livewire\Attributes\Layout;
use Livewire\Component;

class ComunidadComponent extends Component
{
    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.comunidad-component');
    }
}

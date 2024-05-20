<?php

namespace App\Livewire\Componentes\Publica;

use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class ServicioComponent extends Component
{

    public function mount()
    {
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.servicio-component');
    }
}

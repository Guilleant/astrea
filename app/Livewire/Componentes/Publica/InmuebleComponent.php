<?php

namespace App\Livewire\Componentes\Publica;

use App\Services\HabitacionesServices;
use App\Services\InmuebleServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class InmuebleComponent extends Component
{
    use WithPagination;
    use Toast;

    //Para abrir los modales
    public $openmodalinmueble = false;
    public $personalWidth = 'w-6xl';

    public $inmueble = [];
    public $caracteristicas = [];
    public $imagen;
    public $ubicaciongps;

    public function openmodalinmueble()
    {
        $this->openmodalinmueble = true;
    }

    public function mount($id)
    {
        $this->inmueble = $this->getInmueble($id);
        $this->imagen = $this->getImage();
        $this->caracteristicas = $this->inmueble->caracteristicas;
        $this->ubicaciongps = $this->inmueble->ubicaciongps;
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.inmueble-component', [
            'inmueble' => $this->inmueble,
            'caracteristicas' => $this->caracteristicas,
            'imagen' => $this->imagen
        ]);
    }

    public function getImage()
    {
        return ((object) $this->inmueble)->galeria[0]->rutafoto;
    }

    public function getInmueble($id)
    {
        return InmuebleServices::getById($id);
    }

    // Delete action
    public function abrirModal(): void
    {
        $this->openmodalinmueble = true;
    }

    public function cancelDelete(): void
    {
        $this->openmodalinmueble = false;
    }
}

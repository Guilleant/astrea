<?php

namespace App\Livewire\Componentes\Publica;

use App\Services\ServicioServices;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ServicioComponent extends Component
{
    public $servicio = [];
    public $serviceId;

    public $form = [
        'nombre' => '',
        'email' => '',
        'telefono' => '',
        'mensaje' => '',
    ];

    public function mount($id)
    {
        $servicioSeleccionado = $this->allServices()->firstWhere('id', $id);
        if ($servicioSeleccionado) {
            $this->servicio = [
                'nombre' => $servicioSeleccionado->nombre,
                'descripcion' => $servicioSeleccionado->descripcion,
                'ruta_imagen' => 'img/servicio/header-servicio.avif',
            ];
        }

        $this->serviceId = $id;
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.servicio-component', ['servicio' => $this->servicio]);
    }

    public function allServices()
    {
        return ServicioServices::all();
    }
}

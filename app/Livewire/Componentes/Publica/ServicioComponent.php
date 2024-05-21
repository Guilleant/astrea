<?php

namespace App\Livewire\Componentes\Publica;

use Livewire\Attributes\Layout;
use Livewire\Component;

class ServicioComponent extends Component
{
    public $showModal;

    public $servicio = [
        'nombre' => 'Buy to rent',
        'descripcion' => 'Compranos un immueble y nosotros lo rentamos por ti.',
        'ruta_imagen' => 'img/servicio/header-servicio.avif',
    ];

    public $form = [
        'nombre' => '',
        'email' => '',
        'telefono' => '',
        'mensaje' => '',
    ];

    public function mount()
    {
        $this->showModal = false;
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.servicio-component', ['servicio' => $this->servicio]);
    }

    public function openModal()
    {
        $this->showModal = true;
    }
    
    public function closeModal()
    {
        $this->showModal = false;
    }
}

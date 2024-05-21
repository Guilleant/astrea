<?php

namespace App\Livewire\Componentes\Publica;

use Livewire\Attributes\Layout;
use Livewire\Component;

class CiudadComponent extends Component
{ 
    public $carruselActividades = [
        'primerItem' => [
            'id' => 1,
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'nombre' => 'Actividad 1',
            'descripcion' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque.',
            'ruta_redireccion' => 'ciudad',
        ],
        'segundoItem' => [
            'id' => 2,
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'nombre' => 'actividad 2',
            'descripcion' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque.',
            'ruta_redireccion' => 'ciudad',
        ]
    ];

    public $form = [
        'nombre' => '',
        'email' => '',
        'telefono' => '',
        'mensaje' => '',
    ];

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.ciudad-component');
    }

    public function contactar()
    {
        // Lógica para contactar
    }
}

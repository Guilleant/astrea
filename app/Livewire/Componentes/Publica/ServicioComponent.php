<?php

namespace App\Livewire\Componentes\Publica;

use App\Services\ServicioServices;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ServicioComponent extends Component
{
    public $carruselOptionsComunidad = [
        [
            'imagen' => 'img/comunidad/servicios.webp',
            'informacion' => []
        ],
        [
            'imagen' => 'img/comunidad/teletrabajo.avif',
            'informacion' => []
        ],
        [
            'imagen' => 'img/comunidad/header-comunidad.webp',
            'informacion' => []
        ],
        [
            'imagen' => 'img/comunidad/comunidades-virtuales.webp',
            'informacion' => []
        ]
    ];

    public $carruselOptionsAccesibilidad = [
        [
            'imagen' => 'img/comunidad/servicios.webp',
            'informacion' => [
                'nombre' => 'Beneficios de comunidad',
                'descripcion' => 'Estar en la comunidad te ayuda a disfrutar de tu estadia en nuestros colivings'
            ]
        ],
        [
            'imagen' => 'img/comunidad/teletrabajo.avif',
            'informacion' => [
                'nombre' => 'Trabaja desde casa',
                'descripcion' => 'Descubre colivings adecuados para trabajar desde casa sin problemas'
            ]
        ],
        [
            'imagen' => 'img/comunidad/comunidades-virtuales.webp',
            'informacion' => [
                'nombre' => 'Zonas comunes',
                'descripcion' => 'Disfruta de zonas comunitarias donde puedes interactuar con otros colivers'
            ]
        ]
    ];

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.servicio-component');
    }
}

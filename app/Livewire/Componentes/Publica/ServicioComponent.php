<?php

namespace App\Livewire\Componentes\Publica;

use App\Services\ServicioServices;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ServicioComponent extends Component
{
    public $carruselOptionsComunidad = [
        [
            'imagen' => 'img/servicio/comunidad-manos.avif',
            'alt' => 'Foto de Dio Hasbi Saniskoro: https://www.pexels.com/es-es/foto/gente-haciendo-alegria-de-mano-de-grupo-3280130/',
            'informacion' => []
        ],
        [
            'imagen' => 'img/comunidad/reunion-chicas.avif',
            'alt' => 'Foto de Dani Hart: https://www.pexels.com/es-es/foto/mujeres-sentadas-en-sillas-dentro-de-una-habitacion-3719037/',
            'informacion' => []
        ],
        [
            'imagen' => 'img/comunidad/comunidades-virtuales.webp',
            'alt' => 'Foto de blog bancolombia: https://blog.bancolombia.com/tendencias/comunidades-digitales-podcast/',
            'informacion' => []
        ]
    ];

    public $carruselOptionsAccesibilidad = [
        [
            'imagen' => 'img/servicio/comunidad-manos.avif',
            'alt' => 'Foto de Dio Hasbi Saniskoro: https://www.pexels.com/es-es/foto/gente-haciendo-alegria-de-mano-de-grupo-3280130/',
            'informacion' => [
                'nombre' => 'Beneficios de comunidad',
                'descripcion' => 'Estar en la comunidad te ayuda a disfrutar de tu estadia en nuestros colivings'
            ]
        ],
        [
            'imagen' => 'img/servicio/teletrabajo.avif',
            'alt' => 'Foto de SHVETS production: https://www.pexels.com/es-es/foto/mujer-ordenador-portatil-cuaderno-oficina-7516364/',
            'informacion' => [
                'nombre' => 'Trabaja desde casa',
                'descripcion' => 'Descubre colivings adecuados para trabajar desde casa sin problemas'
            ]
        ],
        [
            'imagen' => 'img/servicio/compartiendo.avif',
            'alt' => 'Foto de fauxels: https://www.pexels.com/es-es/foto/compartiendo-comida-3184178/',
            'informacion' => [
                'nombre' => 'Zonas comunes',
                'descripcion' => 'Disfruta de zonas comunitarias donde puedes interactuar con otros colivers'
            ]
        ]
    ];

    public $preguntasFrequentes = [
        [
            'id' => 1,
            'title' => 'Primera pregunta',
            'paragraph' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        ],
        [
            'id' => 2,
            'title' => 'Segunda pregunta',
            'paragraph' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        ],
        [
            'id' => 3,
            'title' => 'Tercera pregunta',
            'paragraph' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        ],
    ];

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.servicio-component');
    }
}

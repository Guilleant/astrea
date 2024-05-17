<?php

namespace App\Livewire\Componentes\Publica;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Mary\Traits\Toast;

class NosotrosComponent extends Component
{
    public $carruselServicios = [
        'primerItem' => [
            'imagen' => 'img/carrusel-servicios/servicio1.avif',
            'title' => 'Buy to rent',
            'paragraph' => 'Compranos un immueble y nosotros lo rentamos por ti.',
            'botonUrl' => '#',
        ],
        'segundoItem' => [
            'imagen' => 'img/carrusel-servicios/servicio2.avif',
            'title' => 'Buy to sell',
            'paragraph' => 'Tienes un immueble y quieres venderlo, nosotros lo vendemos por ti.',
            'botonUrl' => '#',
        ],
        'tercerItem' => [
            'imagen' => 'img/carrusel-servicios/servicio3.avif',
            'title' => 'Rent to rent',
            'paragraph' => 'Tienes un immueble y quieres rentarlo, nosotros lo rentamos por ti.',
            'botonUrl' => '#',
        ],
        'cuartoItem' => [
            'imagen' => 'img/carrusel-servicios/servicio4.avif',
            'title' => 'Remodel to rent',
            'paragraph' => 'Quieres remodelar tu inmueble para rentarlo, nosotros lo remodelamos y lo rentamos por
            ti.',
            'botonUrl' => '#',
        ],
    ];

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.nosotros-component');
    }
}

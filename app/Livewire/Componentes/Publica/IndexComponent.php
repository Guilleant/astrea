<?php

namespace App\Livewire\Componentes\Publica;

use Livewire\Component;
use Livewire\Attributes\Layout;

class IndexComponent extends Component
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

    public $carruselCiudades = [
        'primerItem' => [
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'title' => 'Ciudad 1',
            'paragraph' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque. Duis vulputate commodo.',
            'botonUrl' => '#',
        ],
        'segundoItem' => [
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'title' => 'Ciudad 2',
            'paragraph' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque. Duis vulputate commodo.',
            'botonUrl' => '#',
        ],
        'tercerItem' => [
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'title' => 'Ciudad 3',
            'paragraph' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque. Duis vulputate commodo.',
            'botonUrl' => '#',
        ],
        'cuartoItem' => [
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'title' => 'Ciudad 4',
            'paragraph' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque. Duis vulputate commodo.',
            'botonUrl' => '#',
        ],
    ];

    public $preguntasFrequentes = [
        'primerItem' => [
            'title' => 'Primera pregunta',
            'paragraph' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        ],
        'segundoItem' => [
            'title' => 'Segunda pregunta',
            'paragraph' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        ],
        'tercerItem' => [
            'title' => 'Tercera pregunta',
            'paragraph' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        ],
    ];

    // formulario de contacto
    public $form = [
        'nombre' => '',
        'email' => '',
        'telefono' => '',
        'mensaje' => '',
    ];

    public function contactar()
    {
        // enviar correo
        // Mail::to(config('mail.from.address'))->send(new ContactFormMail($this->form));

        // limpiar formulario
        $this->form = [
            'nombre' => '',
            'email' => '',
            'telefono' => '',
            'mensaje' => '',
        ];

        dd('correo enviado');
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.index-component');
    }
}

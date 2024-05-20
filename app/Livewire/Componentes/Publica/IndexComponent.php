<?php

namespace App\Livewire\Componentes\Publica;

use Livewire\Component;
use Livewire\Attributes\Layout;

class IndexComponent extends Component
{    
    public $carruselServicios = [
        'primerItem' => [
            'id' => 1,
            'imagen' => 'img/carrusel-servicios/servicio1.avif',
            'nombre' => 'Buy to rent',
            'descripcion' => 'Compranos un immueble y nosotros lo rentamos por ti.',
            'ruta_redireccion' => 'servicio',
        ],
        'segundoItem' => [
            'id' => 2,
            'imagen' => 'img/carrusel-servicios/servicio2.avif',
            'nombre' => 'Buy to sell',
            'descripcion' => 'Tienes un immueble y quieres venderlo, nosotros lo vendemos por ti.',
            'ruta_redireccion' => 'servicio',
        ],
        'tercerItem' => [
            'id' => 3,
            'imagen' => 'img/carrusel-servicios/servicio3.avif',
            'nombre' => 'Rent to rent',
            'descripcion' => 'Tienes un immueble y quieres rentarlo, nosotros lo rentamos por ti.',
            'ruta_redireccion' => 'servicio',
        ],
        'cuartoItem' => [
            'id' => 4,
            'imagen' => 'img/carrusel-servicios/servicio4.avif',
            'nombre' => 'Remodel to rent',
            'descripcion' => 'Quieres remodelar tu inmueble para rentarlo, nosotros lo remodelamos y lo rentamos por
            ti.',
            'ruta_redireccion' => 'servicio',
        ],
    ];

    public $carruselCiudades = [
        'primerItem' => [
            'id' => 1,
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'nombre' => 'Ciudad 1',
            'descripcion' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque. Duis vulputate commodo.',
            'ruta_redireccion' => 'ciudad',
        ],
        'segundoItem' => [
            'id' => 2,
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'nombre' => 'Ciudad 2',
            'descripcion' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque. Duis vulputate commodo.',
            'ruta_redireccion' => 'ciudad',
        ],
        'tercerItem' => [
            'id' => 3,
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'nombre' => 'Ciudad 3',
            'descripcion' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque. Duis vulputate commodo.',
            'ruta_redireccion' => 'ciudad',
        ],
        'cuartoItem' => [
            'id' => 4,
            'imagen' => 'https://img.daisyui.com/images/stock/photo-1665553365602-b2fb8e5d1707.jpg',
            'nombre' => 'Ciudad 4',
            'descripcion' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla quam velit, vulputate eu pharetra nec, mattis ac neque. Duis vulputate commodo.',
            'ruta_redireccion' => 'ciudad',
        ],
    ];

    public $preguntasFrequentes = [
        'primerItem' => [
            'id' => 1,
            'title' => 'Primera pregunta',
            'paragraph' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        ],
        'segundoItem' => [
            'id' => 2,
            'title' => 'Segunda pregunta',
            'paragraph' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        ],
        'tercerItem' => [
            'id' => 3,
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

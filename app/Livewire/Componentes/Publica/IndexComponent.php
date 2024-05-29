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
            'imagen' => 'img/ciudad/medellin.avif',
            'nombre' => 'Medellin',
            'descripcion' => 'Vive la experiencia de co-living en Medellín, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.',
            'ruta_redireccion' => 'ciudad',
        ],
        'segundoItem' => [
            'id' => 2,
            'imagen' => 'img/ciudad/cali.avif',
            'nombre' => 'Cali',
            'descripcion' => 'Cali, la capital mundial de la salsa, te espera con una experiencia de co-living vibrante y llena de ritmo. Conoce gente apasionada, disfruta de la vida nocturna y deja que el sabor de la salsa te envuelva.',
            'ruta_redireccion' => 'ciudad',
        ],
        'tercerItem' => [
            'id' => 3,
            'imagen' => 'img/ciudad/bogota.avif',
            'nombre' => 'Bogota',
            'descripcion' => 'Explora la historia y la cultura de Bogotá desde un co-living moderno y confortable. Conéctate con una comunidad internacional y disfruta de la vida en la capital colombiana.',
            'ruta_redireccion' => 'ciudad',
        ],
        'cuartoItem' => [
            'id' => 4,
            'imagen' => 'img/ciudad/barranquilla.avif',
            'nombre' => 'Barranquilla',
            'descripcion' => 'Vive la alegría y la tradición de Barranquilla en un co-living lleno de energía. Disfruta de la cultura caribeña, las playas y el ambiente festivo de la ciudad.',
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

    public $habitaciones = [];

    // formulario de contacto
    public $form = [
        'nombre' => '',
        'email' => '',
        'telefono' => '',
        'mensaje' => '',
    ];

    public function mount()
    {
        $this->habitaciones = $this->allHabitaciones();
    }

    public function contactar()
    {
        // enviar correo
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.index-component');
    }

    public function allHabitaciones()
    {
        return collect([
            [
                'id' => 1,
                'ciudad' => 'Medellin',
                'imagen' => 'https://hotelparkway.com.co/wp-content/uploads/2018/07/habitacion-sencilla4.jpg',
                'likes' => 21,
            ],
            [
                'id' => 2,
                'ciudad' => 'Bogota',
                'imagen' => 'https://crm.elmenut.com/images/composiciones/2021/11/3012/8348-habitacion-infantil-con-cama-simple-y-escritorio-en-paralelo..jpg',
                'likes' => 32,
            ],
            [
                'id' => 3,
                'ciudad' => 'Cali',
                'imagen' => 'https://hotelparkway.com.co/wp-content/uploads/2018/07/habitacion-sencilla4.jpg',
                'likes' => 27,
            ],
            [
                'id' => 4,
                'ciudad' => 'Barranquilla',
                'imagen' => 'https://www.sofitelbarucalablanca.com/wp-content/uploads/sites/19/2023/04/DUF_8644-v-ok-1170x780.jpg',
                'likes' => 24,
            ],
            [
                'id' => 5,
                'ciudad' => 'Medellin',
                'imagen' => 'https://www.hotelsanbara.com/uploads/imagenes/habitaciones/habitacion_estandar_1.jpg',
                'likes' => 45,
            ],
            [
                'id' => 6,
                'ciudad' => 'Cali',
                'imagen' => 'https://www.conely.es/wp-content/uploads/2019/07/decoracion-habitacion-hotel.jpg',
                'likes' => 30,
            ],
        ]);
    }
}

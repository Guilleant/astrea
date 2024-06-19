<?php

namespace App\Livewire\Componentes\Publica;

use Livewire\Attributes\Layout;
use Livewire\Component;

class CiudadComponent extends Component
{
    public $ciudad = [];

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

    public $resenas = [
        [
            'id' => 1,
            'estrellas' => 5,
            'fecha' => '2023-05-15',
            'descripcion' => 'Excelente lugar, muy limpio y cómodo. Altamente recomendado. La ubicación es perfecta para quienes desean estar cerca del centro de la ciudad. El personal fue muy atento y servicial durante toda nuestra estancia.',
            'autor' => [
                'avatar' => 'https://ui-avatars.com/api/?name=Andrea+Lopez&background=0D8ABC&color=fff',
                'nombre' => 'Andrea López Pumarejo',
                'ciudad' => 'Cali',
            ],
        ],
        [
            'id' => 2,
            'estrellas' => 4,
            'fecha' => '2023-05-15',
            'descripcion' => 'Muy buena experiencia. El personal es muy amable y servicial. Las habitaciones son cómodas y limpias. La ubicación es excelente, cerca de restaurantes y tiendas. Lo recomiendo.',
            'autor' => [
                'avatar' => 'https://ui-avatars.com/api/?name=Camilo+Gómez&background=0D8ABC&color=fff',
                'nombre' => 'Camilo Gómez García',
                'ciudad' => 'Medellín',
            ],
        ],
        [
            'id' => 3,
            'estrellas' => 3.8,
            'fecha' => '2023-05-15',
            'descripcion' => 'Bastante bien. El personal es amable y servicial. Las habitaciones son cómodas y limpias. La ubicación es excelente, cerca de restaurantes y tiendas. pero el desayuno podría mejorar.',
            'autor' => [
                'avatar' => 'https://ui-avatars.com/api/?name=Maria+Luisa&background=0D8ABC&color=fff',
                'nombre' => 'María Luisa González',
                'ciudad' => 'Bogotá',
            ],
        ],
        [
            'id' => 4,
            'estrellas' => 4,
            'fecha' => '2023-05-15',
            'descripcion' => 'Muy buena experiencia. El personal es muy amable y servicial. Las habitaciones son cómodas y limpias. La ubicación es excelente, cerca de restaurantes y tiendas. Lo recomiendo.',
            'autor' => [
                'avatar' => 'https://ui-avatars.com/api/?name=Juan+Carlos&background=0D8ABC&color=fff',
                'nombre' => 'Juan Carlos Pérez',
                'ciudad' => 'Barranquilla',
            ],
        ],
    ];

    public $form = [
        'nombre' => '',
        'email' => '',
        'telefono' => '',
        'mensaje' => '',
    ];

    public function mount($id)
    {
        $ciudadSeleccionada = $this->allCities()->firstWhere('id', $id);
        $this->ciudad = [
            'nombre' => $ciudadSeleccionada['nombre'],
            'descripcion' => $ciudadSeleccionada['descripcion'],
            'ruta_imagen' => $ciudadSeleccionada['imagen'],
            'habitaciones' => $ciudadSeleccionada['habitaciones'],
        ];
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.ciudad-component', ['ciudad' => $this->ciudad]);
    }

    public function allCities()
    {
        return collect([
            [
                'id' => 1,
                'imagen' => 'img/ciudad/medellin.avif',
                'nombre' => 'Medellin',
                'descripcion' => 'Vive la experiencia de co-living en Medellín, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.',
                'ruta_redireccion' => 'ciudad',
                'habitaciones' => [
                    ['id' => 1, 'nombre' => 'El poblado', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas tempore laborum? Minima eaque quis unde quam quasi quia fugit.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 2, 'nombre' => 'Laureles', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas tempore laborum? Minima eaque quis unde quam quasi quia fugit.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 3, 'nombre' => 'Envigado', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas tempore laborum? Minima eaque quis unde quam quasi quia fugit.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 4, 'nombre' => 'Belén', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas tempore laborum? Minima eaque quis unde quam quasi quia fugit.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 5, 'nombre' => 'Manrique', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas tempore laborum? Minima eaque quis unde quam quasi quia fugit.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 6, 'nombre' => 'Castilla', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas tempore laborum? Minima eaque quis unde quam quasi quia fugit.', 'ruta_redireccion' => 'habitacion'],
                ],
            ],
            [
                'id' => 2,
                'imagen' => 'img/ciudad/cali.avif',
                'nombre' => 'Cali',
                'descripcion' => 'Cali, la capital mundial de la salsa, te espera con una experiencia de co-living vibrante y llena de ritmo. Conoce gente apasionada, disfruta de la vida nocturna y deja que el sabor de la salsa te envuelva.',
                'ruta_redireccion' => 'ciudad',
                'habitaciones' => [
                    ['id' => 1, 'nombre' => 'La paz', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 2, 'nombre' => 'San fernando', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 3, 'nombre' => 'El lido', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 4, 'nombre' => 'El guabal', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 5, 'nombre' => 'El peñon', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 6, 'nombre' => 'El ingenio', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                ],
            ],
            [
                'id' => 3,
                'imagen' => 'img/ciudad/bogota.avif',
                'nombre' => 'Bogota',
                'descripcion' => 'Explora la historia y la cultura de Bogotá desde un co-living moderno y confortable. Conéctate con una comunidad internacional y disfruta de la vida en la capital colombiana.',
                'ruta_redireccion' => 'ciudad',
                'habitaciones' => [
                    ['id' => 1, 'nombre' => 'Bosa', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 2, 'nombre' => 'Suba', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 3, 'nombre' => 'Usaquen', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 4, 'nombre' => 'Chapinero', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 5, 'nombre' => 'Kennedy', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 6, 'nombre' => 'Fontibon', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                ],
            ],
            [
                'id' => 4,
                'imagen' => 'img/ciudad/barranquilla.avif',
                'nombre' => 'Barranquilla',
                'descripcion' => 'Vive la alegría y la tradición de Barranquilla en un co-living lleno de energía. Disfruta de la cultura caribeña, las playas y el ambiente festivo de la ciudad.',
                'ruta_redireccion' => 'ciudad',
                'habitaciones' => [
                    ['id' => 1, 'nombre' => 'El prado', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 2, 'nombre' => 'La chinita', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 3, 'nombre' => 'San roque', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 4, 'nombre' => 'Santa helena', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 5, 'nombre' => 'Simon bolivar', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                    ['id' => 6, 'nombre' => 'Tayrona', 'descripcion' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum ipsum quaerat, optio quis praesentium assumenda, nesciunt ipsam vero nam voluptas.', 'ruta_redireccion' => 'habitacion'],
                ],
            ],
        ]);
    }

    public function contactar()
    {
        // Lógica para contactar
    }
}

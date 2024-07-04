<?php

namespace App\Livewire\Componentes\Publica;

use App\Models\Habitacion;
use App\Services\InmuebleServices;
use Livewire\Component;
use Livewire\Attributes\Layout;

class IndexComponent extends Component
{
    public $servicios = [
        [
            'id' => 1,
            'imagen' => 'img/carrusel-servicios/servicio1.avif',
            'nombre' => 'Buy to rent',
            'descripcion' => 'Compranos un immueble y nosotros lo rentamos por ti.',
            'ruta_redireccion' => 'servicio',
        ],
        [
            'id' => 2,
            'imagen' => 'img/carrusel-servicios/servicio2.avif',
            'nombre' => 'Buy to sell',
            'descripcion' => 'Tienes un immueble y quieres venderlo, nosotros lo vendemos por ti.',
            'ruta_redireccion' => 'servicio',
        ],
        [
            'id' => 3,
            'imagen' => 'img/carrusel-servicios/servicio3.avif',
            'nombre' => 'Rent to rent',
            'descripcion' => 'Tienes un immueble y quieres rentarlo, nosotros lo rentamos por ti.',
            'ruta_redireccion' => 'servicio',
        ],
        [
            'id' => 4,
            'imagen' => 'img/carrusel-servicios/servicio4.avif',
            'nombre' => 'Remodel to rent',
            'descripcion' => 'Quieres remodelar tu inmueble para rentarlo, nosotros lo remodelamos y lo rentamos por
            ti.',
            'ruta_redireccion' => 'servicio',
        ],
    ];

    public $ciudades = [];

    public $beneficios = [
        ['nombre' => 'Beneficio 1', 'descripcion' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
        ['nombre' => 'Beneficio 2', 'descripcion' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
        ['nombre' => 'Beneficio 3', 'descripcion' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
        ['nombre' => 'Beneficio 4', 'descripcion' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
        ['nombre' => 'Beneficio 5', 'descripcion' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
        ['nombre' => 'Beneficio 6', 'descripcion' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'],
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
        $inmuebles = $this->allInmuebles();
        $habitacionesBd = $this->allHabitaciones();

        $habitaciones = $habitacionesBd->map(function ($habitacion) {
            return [
                'id' => $habitacion->id,
                'ciudad' => $habitacion->inmueble->ciudad->nombre,
                'imagen' => 'storage/' . $habitacion->galeria[0]->rutafoto,
                'likes' => $habitacion->likes,
            ];
        });

        $this->habitaciones = $habitaciones->sortByDesc('likes')->take(6);

        $this->ciudades = $inmuebles->map(function ($inmueble) {
            return [
                'id' => $inmueble->ciudad->id,
                'imagen' => $inmueble->ciudad->galeria[0]->rutafoto,
                'nombre' => $inmueble->ciudad->nombre_municipio,
                'descripcion' => 'Vive la experiencia de co-living en ' . $inmueble->ciudad->nombre_municipio . ', la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.',
            ];
        })->unique('id')->values(); // Asegura que las ciudades sean únicas por 'id'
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
        return Habitacion::all();
    }

    public function allInmuebles()
    {
        return InmuebleServices::all();
    }
}

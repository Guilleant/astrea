<?php

namespace App\Livewire\Componentes\Publica;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Mary\Traits\Toast;

class NosotrosComponent extends Component
{
    public $servicios = [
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

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.nosotros-component');
    }
}

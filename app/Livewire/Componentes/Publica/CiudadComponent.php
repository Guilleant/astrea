<?php

namespace App\Livewire\Componentes\Publica;

use App\Models\Ciudad;
use App\Models\Habitacion;
use Livewire\Attributes\Layout;
use Livewire\Component;

class CiudadComponent extends Component
{
    public $modalHabitacion = false;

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
        $ciudadSeleccionada = $this->allCities()->where('id', $id)->first();
        $habitaciones = Habitacion::whereHas('inmueble', function ($query) use ($ciudadSeleccionada) {
            $query->where('ciudad_id', $ciudadSeleccionada->id);
        })->get();
        $this->ciudad = [
            'id' => $ciudadSeleccionada->id,
            'ruta_imagen' => $ciudadSeleccionada->galeria[0]->rutafoto,
            'nombre' => $ciudadSeleccionada->nombre_municipio,
            'descripcion' => 'Disfruta de ' . $this->parseName($ciudadSeleccionada->nombre_municipio) . ' una ciudad con muy linda gente y sitios espectaculares',
            'habitaciones' => $habitaciones,
        ];
        // dd($this->ciudad);
    }

    public function parseName($name)
    {
        $cityNames = [
            'medellÍn' => 'medellin',
            'bogotÁ d.c' => 'bogota',
            'barranquilla' => 'barranquilla',
            'calÍ' => 'cali'
        ];

        $lowerName = strtolower($name);
        return $cityNames[$lowerName] ?? $lowerName;
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.ciudad-component', ['ciudad' => $this->ciudad]);
    }

    public function allCities()
    {
        return Ciudad::all();
    }

    // public function arrendar($id)
    // {
    //     $habitacion = Habitacion::find($id);
    //     if ($habitacion) {
    //         $this->modalHabitacion = true;
    //     } else {
    //         $this->modalHabitacion = false;
    //     }
    // }

    public function contactar()
    {
        // Lógica para contactar
    }
}

<?php

namespace App\Livewire\Componentes\Publica;

use App\Models\Ciudad;
use App\Models\Habitacion;
use App\Models\Resena;
use App\Services\HabitacionesServices;
use App\Utils\Globals;
use Livewire\Attributes\Layout;
use Livewire\Component;

class CiudadComponent extends Component
{
    public $modalHabitacion = false;
    public $personalWidth = Globals::W_6XL;
    public $habitacionSeleccionada = [];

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

    public $resenas = [];

    public $form = [
        'nombre' => '',
        'email' => '',
        'telefono' => '',
        'mensaje' => '',
    ];

    public function mount($id)
    {
        $ciudadSeleccionada = $this->allCities()->where('id', $id)->first();

        $ciudadesPrincipales = [
            [
                'id' => 1,
                'nombre' => 'Medellín',
                'imagen' => 'img/ciudad/medellin.avif',
                'descripcion' => 'Vive la experiencia de co-living en Medellín, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.'
            ],
            [
                'id' => 122,
                'nombre' => 'Barranquilla',
                'imagen' => 'img/ciudad/barranquilla.avif',
                'descripcion' => 'Vive la experiencia de co-living en Barranquilla, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.'
            ],
            [
                'id' => 1011,
                'nombre' => 'Cali',
                'imagen' => 'img/ciudad/cali.avif',
                'descripcion' => 'Vive la experiencia de co-living en Cali, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.'
            ],
            [
                'id' => 1081,
                'nombre' => 'Cartagena',
                'imagen' => 'img/ciudad/cartagena.avif',
                'descripcion' => 'Vive la experiencia de co-living en Cartagena, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.'
            ],
            [
                'id' => 948,
                'nombre' => 'Bogotá',
                'imagen' => 'img/ciudad/bogota.avif',
                'descripcion' => 'Vive la experiencia de co-living en Bogotá, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.'
            ],
        ];

        // Si la ciudad no está en la base de datos, buscar en las ciudades principales
        if (!$ciudadSeleccionada) {
            $ciudadSeleccionada = collect($ciudadesPrincipales)->firstWhere('id', $id);

            // Si no se encuentra ni en la base de datos ni en las ciudades principales, redirigir
            if (!$ciudadSeleccionada) {
                return redirect()->route('inicio');
            }

            // Convertir el array a un objeto para usar notación de flecha
            $ciudadSeleccionada = (object) $ciudadSeleccionada;
        }

        $habitaciones = Habitacion::whereHas('inmueble', function ($query) use ($ciudadSeleccionada) {
            $query->where('ciudad_id', $ciudadSeleccionada->id);
        })->get();

        $this->ciudad = [
            'id' => $ciudadSeleccionada->id,
            'ruta_imagen' => isset($ciudadSeleccionada->galeria) && $ciudadSeleccionada->galeria->count() > 0 ? $ciudadSeleccionada->galeria[0]->rutafoto : 'img/ciudad/default.avif',
            'nombre' => isset($ciudadSeleccionada->nombre) ? $ciudadSeleccionada->nombre : $ciudadSeleccionada->nombre_municipio,
            'descripcion' => 'Disfruta de ' . $this->parseName($ciudadSeleccionada->nombre) . ' una ciudad con muy linda gente y sitios espectaculares',
            'habitaciones' => $habitaciones,
        ];

        $this->resenas = Resena::all()->take(6);
    }


    public function parseName($name)
    {
        $cityNames = [
            'medellÍn' => 'medellin',
            'bogotÁ d.c' => 'bogota',
            'barranquilla' => 'barranquilla',
            'calÍ' => 'cali',
            'cartagena' => 'cartagena',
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

    public function abrirModalHabitacion($id)
    {
        $habitacion = HabitacionesServices::getById($id);
        if ($habitacion) {
            $this->habitacionSeleccionada = $habitacion;
            $this->modalHabitacion = true;
        } else {
            $this->modalHabitacion = false;
        }
    }

    public function contactar()
    {
        // Lógica para contactar
    }
}

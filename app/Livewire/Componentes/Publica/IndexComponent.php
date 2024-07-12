<?php

namespace App\Livewire\Componentes\Publica;

use App\Mail\ContactUsMail;
use App\Models\Ciudad;
use App\Models\Resena;
use App\Services\HabitacionesServices;
use App\Services\InmuebleServices;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Mary\Traits\Toast;

class IndexComponent extends Component
{
    use Toast;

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

    public $resenas = [];

    public $habitaciones = [];

    // formulario de contacto
    public $form = [
        'nombre' => '',
        'correo' => '',
        'telefono' => '',
        'mensaje' => '',
    ];

    public function mount()
    {
        $ciudadesPrincipales = [
            [
                'id' => 1,
                'nombre' => 'Medellín',
                'imagen' => 'img/ciudad/medellin.avif',
                'descripcion' => 'Vive la experiencia de co-living en Medellín, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.'
            ],
            [
                'id' => 122,
                'nombre' => 'Barraquilla',
                'imagen' => 'img/ciudad/barranquilla.avif',
                'descripcion' => 'Vive la experiencia de co-living en Barranquilla, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.'
            ],
            [
                'id' => 1011,
                'nombre' => 'Calí',
                'imagen' => 'img/ciudad/cali.avif',
                'descripcion' => 'Vive la experiencia de co-living en Calí, la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.'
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

        // ids [1, 122, 1011, 1081, 948]
        $this->ciudades = Ciudad::whereIn('id', [1, 122, 1011, 1081, 948])->get();

        // $inmuebles = $this->allInmuebles();
        $habitaciones = $this->allHabitaciones();

        // $this->resenas = $this->allResenas()->take(6);

        $this->habitaciones = $habitaciones->sortByDesc('likes')->take(6);

        // if ($inmuebles->count() == 0) {
        //     $this->ciudades = $ciudadesPrincipales;
        // } else {
        //     $this->ciudades = $inmuebles->map(function ($inmueble) {
        //         return [
        //             'id' => $inmueble->ciudad->id,
        //             'imagen' => $inmueble->ciudad->galeria->count() > 0 ? $inmueble->ciudad->galeria[0]->rutafoto : 'img/ciudad/default.avif',
        //             'nombre' => $inmueble->ciudad->nombre_municipio,
        //             'descripcion' => 'Vive la experiencia de co-living en ' . $inmueble->ciudad->nombre_municipio . ', la ciudad de la eterna primavera. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.',
        //         ];
        //     })->unique('id')->values();
        // }
    }

    public function contactar()
    {
        $this->validate(
            [
                'form.nombre' => 'required|string',
                'form.correo' => 'required|email',
                'form.telefono' => 'required|string',
                'form.mensaje' => 'required|string',
            ],
            [
                'form.nombre.required' => 'El campo nombre es requerido',
                'form.correo.required' => 'El campo email es requerido',
                'form.correo.email' => 'El campo email debe ser un correo válido',
                'form.telefono.required' => 'El campo teléfono es requerido',
                'form.mensaje.required' => 'El campo mensaje es requerido',
            ]
        );
        try {
            Mail::to(env('MAIL_FROM_ADDRESS', 'jhobahego23@gmail.com'))
                ->send(new ContactUsMail(
                    $this->form['nombre'],
                    $this->form['correo'],
                    $this->form['telefono'],
                    $this->form['mensaje']
                ));

            $this->reset('form');

            $this->success(
                'Mensaje enviado correctamente',
                'Gracias por contactarnos, en breve nos pondremos en contacto contigo.',
                css: 'text-white bg-[#1ec1b1] border border-[#1ec1b1]/50',
            );
        } catch (\Exception $e) {
            dd($e);
            $this->error(
                'Error al enviar el mensaje',
                'Por favor intenta de nuevo más tarde.',
                css: 'text-white bg-[#f44336] border border-[#f44336]/50',
            );
        }
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.index-component');
    }

    public function allHabitaciones()
    {
        return HabitacionesServices::all();
    }

    public function allInmuebles()
    {
        return InmuebleServices::all();
    }

    public function allResenas()
    {
        return Resena::all();
    }
}

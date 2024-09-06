<?php

namespace App\Livewire\Componentes\Publica;

use App\Mail\ContactUsMail;
use App\Models\Resena;
use App\Services\HabitacionesServices;
use App\Services\InmuebleServices;
use App\Services\RegionDepartamentoMunicipioServices;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Mary\Traits\Toast;

class IndexComponent extends Component
{
    use Toast;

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
    public $hasHabitaciones = false;

    // formulario de contacto
    public $form = [
        'nombre' => '',
        'correo' => '',
        'telefono' => '',
        'mensaje' => '',
    ];

    public function mount()
    {
        $this->ciudades = RegionDepartamentoMunicipioServices::getPrincipalCities();

        $habitaciones = $this->allHabitaciones();
        // necesito verificar si tengo habitaciones y guardar el false o true en la variable hasHabitaciones
        $this->hasHabitaciones = $habitaciones->count() > 0 ? true : false;

        $this->resenas = $this->allResenas()->take(6);

        $this->habitaciones = $habitaciones->sortByDesc('likes')->take(6);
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
                'form.correo.required' => 'El campo correo es requerido',
                'form.correo.email' => 'El campo correo debe ser un correo válido',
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

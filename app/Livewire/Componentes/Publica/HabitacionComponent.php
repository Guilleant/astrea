<?php

namespace App\Livewire\Componentes\Publica;

use App\Models\Caracteristica;
use App\Services\HabitacionesServices;
use Hashids\Hashids;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Utils\Globals;

class HabitacionComponent extends Component
{
    public $habitacion = [];
    public $cantidadResenas = 12;
    public $hashIdHabitacion;
    public $OpenModalArrendar = false;
    public $personalWidth = Globals::W_6XL;

    public $valoraciones = [];
    public $movilidads = [];

    public function mount($id)
    {
        // Aun no hasheo los ids al mandarlos por la url (jhon)
        if (!is_numeric($id)) {
            $this->hashIdHabitacion = $id;
            $id = $this->decodificarId($id);
        }

        $this->habitacion = $this->findHabitacion($id);
        if (empty($this->habitacion)) {
            return redirect()->route('ciudades');
        }

        $valoracionesBD = $this->habitacion->valoraciones()->orderBy('created_at', 'desc')->limit($this->cantidadResenas)->get();

        foreach ($valoracionesBD as $valoracion) {
            $objetoA = [
                'nombre' => $valoracion->tipoValoracion->nombre,
                'descripcion' => $valoracion->descripcion,
                'valoracion' => $valoracion->valoracion,
            ];
            array_push($this->valoraciones, $objetoA);
        }

        $movilidadsBD = $this->habitacion->movilidades()->get();
        foreach ($movilidadsBD as $movilidad) {
            $objetoB = [
                'nombre' => $movilidad->tipomovilidad->nombre,
                'descripcion' => $movilidad->descripcion,
                'ubicaciongps' => $movilidad->inmueble->ubicaciongps,
            ];
            array_push($this->movilidads, $objetoB);
        }
    }

    public function findHabitacion($id)
    {
        return HabitacionesServices::getById($id);
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        $caracteristicas = Caracteristica::all();
        // dd($caracteristicas);
        return view('livewire.componentes.publica.habitacion-component', ['habitacion' => $this->habitacion, 'caracteristicas' => $caracteristicas]);
    }

    public function decodificarId($encodedId)
    {
        $hashids = $this->getHashids();
        $decodedValues = $hashids->decode($encodedId);
        return !empty($decodedValues) ? $decodedValues[0] : null;
    }

    private function getHashids()
    {
        return new Hashids(env('HASHIDS_SALT'), 8);
    }

    public function modalArrendar()
    {
        $this->OpenModalArrendar = true;
    }
}

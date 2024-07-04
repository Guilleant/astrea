<?php

namespace App\Livewire\Componentes\Publica;

use App\Models\Caracteristica;
use App\Models\Habitacion;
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
    public $personalWidth = Globals::W_7XL;


    public function mount($id)
    {
        // $this->hashIdHabitacion = $id;
        // $id = $this->decodificarId($id);

        $this->habitacion = $this->findHabitacion($id);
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

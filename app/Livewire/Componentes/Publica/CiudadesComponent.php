<?php

namespace App\Livewire\Componentes\Publica;

use App\Models\ciudad;
use App\Models\Inmueble;
use Hashids\Hashids;
use Livewire\Component;
use Livewire\Attributes\Layout;

class CiudadesComponent extends Component
{

    public $ciudad = 0;
    public $inmuebles;
    public $imagenes = [];
    public $listahabitaciones = [];


    #[Layout('components.layouts.publica')]

    public function render()
    {
        $inmueblesPorCiudades = $this->inmueblesPorCiudad();
        $listaCiudades = $this->listaciudades();

        $inmuebles = $this->inmuebles;

        if ($this->ciudad != 0) {
            $this->ciudad = $this->decodificarId($this->ciudad);
            $this->inmuebles = $this->inmueblesCiudad($this->ciudad);
        }


        return view('livewire.componentes.publica.ciudades', compact('inmueblesPorCiudades', 'listaCiudades', 'inmuebles'));
    }


    public function inmueblesPorCiudad()
    {
        $inmuebles = Inmueble::whereHas('ciudad')->get()->unique('ciudad_id');
        $hashids = new Hashids();

        $hashids = $this->getHashids();

        return $inmuebles->map(function ($inmueble) use ($hashids) {
            $inmueble->encoded_id = $hashids->encode($inmueble->id);
            return $inmueble;
        });
    }


    public function listaciudades()
    {
        $ciudadesConInmuebles = Ciudad::whereHas('inmuebles')
            ->distinct()
            ->get(['id', 'nombre_municipio']); // Asegúrate de que 'nombre' es el campo correcto en tu modelo

        $hashids = $this->getHashids();

        return collect($ciudadesConInmuebles->toArray())
            ->map(function ($item) use ($hashids) {
                return [
                    'id' => $hashids->encode($item['id']),
                    'name' => $item['nombre_municipio']
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Todas las ciudades'
            ])
            ->toArray();
    }


    private function getHashids()
    {
        return new Hashids(env('HASHIDS_SALT'), 8);
    }

    public function inmueblesCiudad($ciudad)
    {
        $hashids = $this->getHashids();

        $this->listahabitaciones = Inmueble::with(['habitaciones', 'galerias'])
            ->where('ciudad_id', $ciudad)
            ->get()
            ->map(function ($inmueble) use ($hashids) {
                return [
                    'id' => $hashids->encode($inmueble->id),
                    'habitaciones' => $inmueble->habitaciones->map(function ($habitacion) use ($hashids) {
                        return [
                            'id' => $habitacion->id,
                            'hashed_id' => $hashids->encode($habitacion->id),
                            'descripcion' => $habitacion->descripcion,
                            'inmueble_id' => $habitacion->inmueble_id,
                            'likes' => $habitacion->likes

                        ];
                    }),
                    'galerias' => $inmueble->galerias->pluck('rutafoto'),
                    'ciudad' => $inmueble->ciudad->nombre,
                ];
            });
    }

    public function decodificarId($encodedId)
    {
        $hashids = $this->getHashids();
        $decodedValues = $hashids->decode($encodedId);

        return !empty($decodedValues) ? $decodedValues[0] : null;
    }
}

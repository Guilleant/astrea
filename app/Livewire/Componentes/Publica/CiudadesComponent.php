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

    public $imagenes = [];
    public $listahabitaciones = [];


    #[Layout('components.layouts.publica')]

    public function render()
    {
        $habitacionesPorCiudad = $this->habitacionesPorCiudad();
        $listaCiudades = $this->listaciudades();

        if ($this->ciudad != 0) {
            $this->ciudad = $this->decodificarId($this->ciudad);
            $habitacionesPorCiudad = $this->habitacionesCiudad($this->ciudad);
        }

        
        return view('livewire.componentes.publica.ciudades', compact('habitacionesPorCiudad', 'listaCiudades'));
    }

    public function cuidadId($id)
    {
        $this->ciudad = $id;
    }

    public function habitacionesPorCiudad()
    {
        // Obtener inmuebles que pertenecen a la ciudad especificada
        $inmuebles = Inmueble::with('habitaciones', 'ciudad')->get();

        $hashids = $this->getHashids();

        // Mapea los inmuebles para obtener las habitaciones y la ciudad
        $habitacionesPorCiudad = $inmuebles->flatMap(function ($inmueble) use ($hashids) {
            return $inmueble->habitaciones->map(function ($habitacion) use ($inmueble, $hashids) {
                return [

                    'hashed_id' => $hashids->encode($inmueble->ciudad_id),
                    'ciudad_nombre' => $inmueble->ciudad->nombre_municipio,
                    'galerias' => $habitacion->galeria->pluck('rutafoto'),
                ];
            });
        });

        return $habitacionesPorCiudad;
    }


    public function listaciudades()
    {
        $ciudadesConInmuebles = Ciudad::whereHas('inmuebles')
            ->distinct()
            ->get(['id', 'nombre_municipio']);

        $hashids = $this->getHashids();

        return collect($ciudadesConInmuebles->toArray())
            ->map(function ($item) use ($hashids) {
                return [
                    'id' => $hashids->encode($item['id']),
                    'name' => $item['nombre_municipio']
                ];
            })
            ->prepend([
                'id' => $hashids->encode(0),
                'name' => 'Todas las ciudades'
            ])
            ->toArray();
    }


    private function getHashids()
    {
        return new Hashids(env('HASHIDS_SALT'), 8);
    }

    public function habitacionesCiudad($ciudad)
    {
        $hashids = $this->getHashids();

        $this->listahabitaciones = Inmueble::with(['habitaciones', 'galeria'])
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
                    'galerias' => $inmueble->galeria->pluck('rutafoto'),
                    'ciudad' => $inmueble->ciudad->nombre_municipio,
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

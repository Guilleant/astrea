<?php

namespace App\Livewire\Componentes\Publica;

use App\Models\ciudad;
use App\Models\Habitacion;
use App\Models\Inmueble;
use Hashids\Hashids;
use Livewire\Component;
use Livewire\Attributes\Layout;

class CiudadesComponent extends Component
{

    public $ciudad;
    public $idCero;
    public $ciudadSeleccionada;


    public $imagenes = [];
    public $listahabitaciones = [];


    #[Layout('components.layouts.publica')]

    public function render()
    {
        $listaCiudades = $this->listaciudades();

        if ($this->ciudad == $this->idCero) {
            $this->ciudadSeleccionada = null;
            $habitacionesPorCiudad = $this->habitacionesPorCiudad();
        }else {
            $this->ciudadSeleccionada = $this->decodificarId($this->ciudad);
            $habitacionesPorCiudad = $this->habitacionesCiudad($this->ciudadSeleccionada);
        }

        return view('livewire.componentes.publica.ciudades', compact('habitacionesPorCiudad', 'listaCiudades'));
    }
    public function mount()
    {
        $this->idCero = $this->encodedId(0);
        $this->ciudad = $this->encodedId(0);
    }

    public function habitacionesPorCiudad()
    {

        $hashids = $this->getHashids();

        $ciudadesConInmuebles = Ciudad::whereHas('inmuebles.habitaciones.galeria')
            ->with(['inmuebles' => function ($query) {
                $query->whereHas('habitaciones.galeria')
                    ->with(['habitaciones' => function ($q) {
                        $q->with('galeria');
                    }]);
            }])
            ->get(['id', 'nombre_municipio']);

        return $ciudadesConInmuebles->map(function ($ciudad) use ($hashids) {
            $inmueble = $ciudad->inmuebles->first(function ($inmueble) {
                return $inmueble->habitaciones->isNotEmpty() &&
                    $inmueble->habitaciones->first()->galeria->isNotEmpty();
            });

            $habitacion = $inmueble ? $inmueble->habitaciones->first() : null;
            $imagen = null;

            if ($habitacion && $habitacion->galeria->isNotEmpty()) {
                $imagen = $habitacion->galeria->first()->rutafoto;
            }

            return [
                'id' => $hashids->encode($ciudad->id),
                'ciudad_nombre' => $ciudad->nombre_municipio,
                'imagen' => $imagen,
            ];
        })->values()->toArray();
    }


    public function listaciudades()
    {
        $ciudades = Ciudad::whereHas('inmuebles')
            ->distinct()
            ->get(['id', 'nombre_municipio']);

        $hashids = $this->getHashids();

        return collect($ciudades->toArray())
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

        $this->listahabitaciones = Habitacion::with(['inmueble', 'galeria'])
            ->whereHas('inmueble', function ($query) use ($ciudad) {
                $query->where('ciudad_id', $ciudad);
            })
            ->get()
            ->map(function ($habitacion) use ($hashids) {
                return [
                    'id' => $habitacion->id,
                    'hashed_id' => $hashids->encode($habitacion->id),
                    'descripcion' => $habitacion->descripcion,
                    'inmueble_id' => $habitacion->inmueble_id,
                    'likes' => $habitacion->likes,
                    'galerias' => $habitacion->galeria->pluck('rutafoto'),
                    'ciudad' => $habitacion->inmueble->ciudad->nombre_municipio,
                ];
            });

        return $this->listahabitaciones;
    }

    public function decodificarId($encodedId)
    {
        $hashids = $this->getHashids();
        $decodedValues = $hashids->decode($encodedId);

        return !empty($decodedValues) ? $decodedValues[0] : null;
    }
    public function encodedId($id)
    {
        $hashids = $this->getHashids();
        return $hashids->encode($id);
    }
    public function cuidadId($id)
    {
        $this->ciudad = $id;
    }
}

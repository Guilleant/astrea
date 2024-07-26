<?php

namespace App\Livewire\Componentes\Publica;

use App\Models\Caracteristica;
use App\Services\HabitacionesServices;
use App\Services\HashServices;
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
    public $id_hash;
    public $hashids;
    public $ubicaciongps;

    public $carruselOptionsHabitacion = [];

    public function mount($id)
    {
        $this->id_hash = $id;
        // Aun no hasheo los ids al mandarlos por la url (jhon)
        if (!is_numeric($id)) {
            $this->hashIdHabitacion = $id;
            $id = HashServices::decodeId($id);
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

        $this->ubicaciongps = $this->habitacion->inmueble->ubicaciongps;
        if ($this->ubicaciongps == null) {
            $nombreCiudad = $this->habitacion->inmueble->ciudad->nombre_municipio;

            // Quitar tilde y pasar a todo minusculas en $nombreCiudad
            $nombreCiudad = strtolower($nombreCiudad);
            $nombreCiudad = str_replace('á', 'a', $nombreCiudad);
            $nombreCiudad = str_replace('é', 'e', $nombreCiudad);
            $nombreCiudad = str_replace('í', 'i', $nombreCiudad);
            $nombreCiudad = str_replace('ó', 'o', $nombreCiudad);
            $nombreCiudad = str_replace('ú', 'u', $nombreCiudad);

            $ubicaciones = [
                'bogota' => '{ "lat": 4.60971, "lng": -74.08175 }',
                'medellin' => '{ "lat": 6.25184, "lng": -75.56359 }',
                'cali' => '{ "lat": 3.43722, "lng": -76.5225 }',
                'barranquilla' => '{ "lat": 10.96389, "lng": -74.79639 }',
                'cartagena' => '{ "lat": 10.39972, "lng": -75.51444 }',
            ];

            $this->ubicaciongps = $ubicaciones[$nombreCiudad];
        }

        $imagenesHabitacion = $this->habitacion->galeria;
        foreach ($imagenesHabitacion as $imagen) {
            $objeto = [
                'imagen' => str_replace("public/", "storage/", $imagen->rutafoto),
                'informacion' => []
            ];
            array_push($this->carruselOptionsHabitacion, $objeto);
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
        return view('livewire.componentes.publica.habitacion-component', ['habitacion' => $this->habitacion, 'caracteristicas' => $caracteristicas, 'id_hash' => $this->id_hash]);
    }

    public function modalArrendar()
    {
        $this->OpenModalArrendar = true;
    }
}

<?php

namespace App\Livewire\Componentes\Publica;

use App\Services\InmuebleServices;
use App\Utils\Globals;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class InmuebleComponent extends Component
{
    use WithPagination;
    use Toast;

    //Para abrir los modales
    public $openmodalinmueble = false;
    public $personalWidth = Globals::W_5XL;

    // public $inmueble = [];
    public $inmueble;
    public $caracteristicas = [];
    public $imagen;
    public $ubicaciongps;

    public function openmodalinmueble()
    {
        $this->openmodalinmueble = true;
    }

    public function mount($id)
    {
        $this->inmueble = $this->getInmueble($id);
        $this->imagen = $this->getImage();
        $this->caracteristicas = $this->inmueble->caracteristicas;
        $this->ubicaciongps = $this->inmueble->ubicaciongps;

        if ($this->ubicaciongps == null) {
            $nombreCiudad = $this->inmueble->ciudad->nombre_municipio;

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
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.inmueble-component', [
            'inmueble' => $this->inmueble,
            'caracteristicas' => $this->caracteristicas,
            'imagen' => $this->imagen
        ]);
    }

    public function getImage()
    {
        return ((object) $this->inmueble)->galeria[0]->rutafoto ?? null;
    }

    public function getInmueble($id)
    {
        return InmuebleServices::getById($id);
    }

    // Delete action
    public function abrirModal(): void
    {
        $this->openmodalinmueble = true;
    }

    public function cancelDelete(): void
    {
        $this->openmodalinmueble = false;
    }
}

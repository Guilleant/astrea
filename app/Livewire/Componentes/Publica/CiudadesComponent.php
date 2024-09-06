<?php

namespace App\Livewire\Componentes\Publica;

use App\Services\RegionDepartamentoMunicipioServices;
use App\Utils\Globals;
use Livewire\Component;
use Livewire\Attributes\Layout;

class CiudadesComponent extends Component
{
    public $personalWidth = Globals::W_3XL;
    public $modalFiltros = false;

    public $listaCiudades;
    public $optionsCiudades;

    public $ciudadSeleccionada = 0;

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.ciudades');
    }

    public function mount()
    {
        $this->actualizarListaCiudades();
        $this->optionsCiudades = $this->getOptionsCiudades();
    }

    public function ciudadesConHabitaciones($ciudadId = null)
    {
        $ciudadesConHabitaciones = RegionDepartamentoMunicipioServices::getCityWithHabitacions($ciudadId);

        return $ciudadesConHabitaciones->mapWithKeys(function ($ciudad) {
            $habitaciones = $ciudad->inmuebles->flatMap->habitaciones->take(6);
            return [$ciudad->id => [
                'ciudad' => $ciudad,
                'habitaciones' => $habitaciones
            ]];
        });
    }

    public function actualizarListaCiudades()
    {
        $this->listaCiudades = $this->ciudadesConHabitaciones($this->ciudadSeleccionada ?: null);
    }

    public function getOptionsCiudades()
    {
        return $this->listaCiudades->map(function ($item) {
            return [
                'id' => $item['ciudad']['id'],
                'name' => $item['ciudad']['nombre_municipio']
            ];
        })->prepend([
            'id' => 0,
            'name' => 'Todas las ciudades'
        ])->toArray();
    }

    public function updateModalFiltros($value = null)
    {
        $this->modalFiltros = $value ?? false;
        if (!$value) {
            $this->actualizarListaCiudades();
        }
    }

    public function aplicarFiltros()
    {
        $this->actualizarListaCiudades();
        $this->modalFiltros = false;
    }
}

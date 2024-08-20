<?php

namespace App\Livewire\Forms;

use App\Models\RegionDepartamentoMunicipio;
use App\Services\RegionDepartamentoMunicipioServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RegionDepartamentoMunicipioForm extends Form
{
    #[Validate('required', as: 'Nombre del RegionDepartamentoMunicipio',  message: 'El :attribute Es Obligatorio')]
    public $nombre_municipio;

    #[Validate('required', as: 'Descripcion',  message: 'El :attribute Es Obligatorio')]
    public $descripcion;

    // #[Validate('required', as: 'Imagen',  message: 'El :attribute Es Obligatorio')]
    public $imagen;

    #[Validate('string', as: 'Campo retribucion',  message: 'El :attribute debe ser un texto')]
    public $retribucion;

    public $editId = null;
    public ?RegionDepartamentoMunicipio $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre_municipio' => $this->nombre_municipio,
            'galeria' => [
                'descripcion' => $this->descripcion,
                'rutafoto' => $this->imagen,
                'retribucion' => $this->retribucion,
            ]
        ];

        $resp = RegionDepartamentoMunicipioServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setRegionDepartamentoMunicipio(?RegionDepartamentoMunicipio $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre_municipio = $modelItem->nombre_municipio;
        $this->imagen = $this->modelItem->galeria->rutafoto;
        $this->descripcion = $this->modelItem->galeria->descripcion;
        $this->retribucion = $this->modelItem->galeria->retribucion;
    }
}

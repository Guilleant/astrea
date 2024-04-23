<?php

namespace App\Livewire\Forms;

use App\Models\Caracteristica;
use App\Services\CaracteristicaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CaracteristicaForm extends Form
{
    #[Validate('required', as: 'nombre de la caracteristica',  message: 'El :attribute es obligatorio')]
    public $nombre;
    #[Validate('required', as: 'nombre de la caracteristica',  message: 'El :attribute es obligatorio')]
    public $descripcion;

    public $editId = null;
    public ?Caracteristica $caracteristica = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
        ];

        $resp = CaracteristicaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setCaracteristica(?Caracteristica $caracteristica = null)
    {
        $this->caracteristica = $caracteristica;
        $this->editId = $caracteristica->id;
        $this->nombre = $caracteristica->nombre;
        $this->descripcion = $caracteristica->descripcion;
    }
}

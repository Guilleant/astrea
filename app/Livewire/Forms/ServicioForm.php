<?php

namespace App\Livewire\Forms;

use App\Models\Servicio;
use App\Services\ServicioServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ServicioForm extends Form
{
    #[Validate('required', as: 'Nombre del servicio',  message: 'El :attribute Es Obligatorio')]
    public $nombre;
    public $descripcion;

    public $editId = null;
    public ?Servicio $servicio = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion
        ];

        $resp = ServicioServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setServicio(?Servicio $servicio = null)
    {
        $this->servicio = $servicio;
        $this->editId = $servicio->id;
        $this->nombre = $servicio->nombre;
        $this->descripcion = $servicio->descripcion;
    }
}

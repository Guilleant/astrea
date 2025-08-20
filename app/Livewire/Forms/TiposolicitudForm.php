<?php

namespace App\Livewire\Forms;

use App\Models\Tiposolicitud;
use App\Services\TiposolicitudServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TiposolicitudForm extends Form
{
    #[Validate('required', as: 'Nombre del Tiposolicitud',  message: 'El :attribute Es Obligatorio')]
    public $nombreTipoSolicitud;
    public $descripcionTipoSolicitud;

    public $editId = null;
    public ?Tiposolicitud $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombreTipoSolicitud' => $this->nombreTipoSolicitud,
            'descripcionTipoSolicitud' => $this->descripcionTipoSolicitud,
        ];

        $resp = TiposolicitudServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTiposolicitud(?Tiposolicitud $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombreTipoSolicitud = $modelItem->nombreTipoSolicitud;
        $this->descripcionTipoSolicitud = $modelItem->descripcionTipoSolicitud;
    }
}

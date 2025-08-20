<?php

namespace App\Livewire\Forms;

use App\Models\Tipoidentificacion;
use App\Services\TipoidentificacionServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TipoidentificacionForm extends Form
{
    #[Validate('required', as: 'Nombre del Tipoidentificacion',  message: 'El :attribute Es Obligatorio')]
    public $abreviaturaTipoIdentificacion;
    public $nombreTipoIdentificacion;

    public $editId = null;
    public ?Tipoidentificacion $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'abreviaturaTipoIdentificacion' => $this->abreviaturaTipoIdentificacion,
            'nombreTipoIdentificacion' => $this->nombreTipoIdentificacion,
        ];

        $resp = TipoidentificacionServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTipoidentificacion(?Tipoidentificacion $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->abreviaturaTipoIdentificacion = $modelItem->abreviaturaTipoIdentificacion;
        $this->nombreTipoIdentificacion = $modelItem->nombreTipoIdentificacion;
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\Estadoproceso;
use App\Services\EstadoprocesoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class EstadoprocesoForm extends Form
{
    // #[Validate('required', as: 'Archivo', message: 'El :attribute es requerido. Al menos un archivo debe ser cargado.')]
    public $file = [];

    #[Validate('required', as: 'Proceso',  message: 'El :attribute Es Obligatorio')]
    public $proceso_id;
    #[Validate('required', as: 'Estao del proceso',  message: 'El :attribute Es Obligatorio')]
    public $estado_id;
    #[Validate('required', as: 'Días Respuesta',  message: 'La :attribute Es Obligatoria')]
    public $diasrespuesta;
    #[Validate('required', as: 'Observación',  message: 'La :attribute Es Obligatoria')]
    public $observacion;

    public $editId = null;
    public ?Estadoproceso $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'proceso_id' => $this->proceso_id,
            'estado_id' => $this->estado_id,
            'observacion' => $this->observacion,
            'file' => $this->file,
        ];

        $resp = EstadoprocesoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setEstadoproceso(?Estadoproceso $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->proceso_id = $modelItem->proceso_id;
        $this->estado_id = $modelItem->estado_id;
        $this->observacion = $modelItem->observacion;
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\Respuestarecibosuelo;
use App\Services\RespuestarecibosueloServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RespuestarecibosueloForm extends Form
{
    #[Validate('required', as: 'Nombre del Respuestarecibosuelo',  message: 'El :attribute Es Obligatorio')]
    public $solicitudrecibo_id;
public $estado;
public $observaciones;
public $ruta;
public $user_id;

    public $editId = null;
    public ?Respuestarecibosuelo $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'solicitudrecibo_id' => $this->solicitudrecibo_id,
'estado' => $this->estado,
'observaciones' => $this->observaciones,
'ruta' => $this->ruta,
'user_id' => $this->user_id,
        ];

        $resp = RespuestarecibosueloServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setRespuestarecibosuelo(?Respuestarecibosuelo $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->solicitudrecibo_id = $modelItem->solicitudrecibo_id;
$this->estado = $modelItem->estado;
$this->observaciones = $modelItem->observaciones;
$this->ruta = $modelItem->ruta;
$this->user_id = $modelItem->user_id;
    }
}

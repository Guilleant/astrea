<?php

namespace App\Livewire\Forms;

use App\Models\Respuestasolicitudrecibo;
use App\Services\RespuestasolicitudreciboServices;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RespuestasolicitudreciboForm extends Form
{

    #[Validate('required|mimes:pdf', as: 'Archivo', message: 'El :attribute es requerido y debe ser un archivo PDF.')]
    public $file;
    #[Validate('required', as: 'No tiene solicitud',  message: 'Es necesaria la solicitud para la respuesta')]
    public $solicitudrecibo_id;
    #[Validate('required', as: 'Estado',  message: 'Es necesaria el estado de la solicitud')]
    public $estado;
    public $observaciones;
    public $ruta;
    public $user_id;

    public $editId = null;
    public ?Respuestasolicitudrecibo $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'solicitudrecibo_id' => $this->solicitudrecibo_id,
            'estado' => $this->estado,
            'observaciones' => $this->observaciones,
            'ruta' => '',
            'user_id' => Auth::user()->id,
            'file' => $this->file,
        ];

        $resp = RespuestasolicitudreciboServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setRespuestasolicitudrecibo(?Respuestasolicitudrecibo $modelItem = null)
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

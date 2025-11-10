<?php

namespace App\Livewire\Forms;

use App\Models\Redireccion;
use App\Services\RedireccionServices;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RedireccionForm extends Form
{
    #[Validate('required', as: 'Proceso',  message: 'El :attribute Es Obligatorio')]
    public $proceso_id;
    #[Validate('required', as: 'Dependencia',  message: 'La :attribute Es Obligatoria')]
    public $dependencia_id;
    public $user_id;
    #[Validate('required', as: 'Observación',  message: 'La :attribute Es Obligatoria')]
    public $observacion;

    public $editId = null;
    public ?Redireccion $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'proceso_id' => $this->proceso_id,
            'dependencia_id' => $this->dependencia_id,
            'user_id' => Auth::user()?->id,
            'observacion' => $this->observacion,
        ];

        $resp = RedireccionServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setRedireccion(?Redireccion $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->proceso_id = $modelItem->proceso_id;
        $this->dependencia_id = $modelItem->dependencia_id;
        $this->user_id = $modelItem->user_id;
        $this->observacion = $modelItem->observacion;
    }
}

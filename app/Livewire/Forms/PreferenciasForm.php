<?php

namespace App\Livewire\Forms;

use App\Models\Preferencia;
use App\Services\PreferenciaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class PreferenciasForm extends Form
{
    #[Validate('required', as: 'Nombre de la Preferencia',  message: 'El :attribute es Obligatorio')]
    public $nombre;
    #[Validate('required', as: 'descripción de la Preferencia',  message: 'La :attribute es Obligatorio')]
    public $descripcion;

    public $editId = null;
    public ?Preferencia $preferencia = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre'=> $this->nombre ,
            'descripcion'=> $this->descripcion

        ];

        $resp = PreferenciaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setPreferenciass(?Preferencia $preferencia = null)
    {
        $this->preferencia = $preferencia;
        $this->editId = $preferencia->id;
        $this->nombre = $preferencia->nombre;
        $this->descripcion = $preferencia->descripcion;
    }
}

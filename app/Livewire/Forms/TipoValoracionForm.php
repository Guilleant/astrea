<?php

namespace App\Livewire\Forms;

use App\Models\Tipovaloracion;
use App\Services\TipoValoracionServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TipoValoracionForm extends Form
{
    #[Validate('required', as: 'nombre del tipo de valoración',  message: 'El :attribute es obligatorio')]
    public $nombre;
    #[Validate('required', as: 'descripción del tipo de valoración',  message: 'la :attribute es obligatoria')]
    public $descripcion;

    public $editId = null;
    public ?Tipovaloracion $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
        ];

        $resp = TipoValoracionServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTipoValoracion(?TipoValoracion $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
        $this->descripcion = $modelItem->descripcion;
    }
}

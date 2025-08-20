<?php

namespace App\Livewire\Forms;

use App\Models\Ficha;
use App\Services\FichaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class FichaForm extends Form
{
    #[Validate('required', as: 'Nombre del Ficha',  message: 'El :attribute Es Obligatorio')]
    public $nombreFicha;
    public $descripcion;

    public $editId = null;
    public ?Ficha $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombreFicha' => $this->nombreFicha,
            'descripcion' => $this->descripcion,
        ];

        $resp = FichaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setFicha(?Ficha $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombreFicha = $modelItem->nombreFicha;
        $this->descripcion = $modelItem->descripcion;
    }
}

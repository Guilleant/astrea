<?php

namespace App\Livewire\Forms;

use App\Models\Destino;
use App\Services\DestinoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DestinoForm extends Form
{
    #[Validate('required', as: 'Nombre del Destino',  message: 'El :attribute Es Obligatorio')]
    public $letraDestino;
    public $nombreDestino;

    public $editId = null;
    public ?Destino $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'letraDestino' => $this->letraDestino,
            'nombreDestino' => $this->nombreDestino,
        ];

        $resp = DestinoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setDestino(?Destino $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->letraDestino = $modelItem->letraDestino;
        $this->nombreDestino = $modelItem->nombreDestino;
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\Agente;
use App\Services\AgenteServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class AgenteForm extends Form
{
    #[Validate('required', as: 'Nombre del Agente',  message: 'El :attribute Es Obligatorio')]
    public $telefono;

    public $editId = null;
    public ?Agente $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'telefono' => $this->telefono,
        ];

        $resp = AgenteServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setAgente(?Agente $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->telefono = $modelItem->telefono;
    }
}

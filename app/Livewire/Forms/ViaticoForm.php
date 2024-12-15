<?php

namespace App\Livewire\Forms;

use App\Models\Viatico;
use App\Services\ViaticoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ViaticoForm extends Form
{
    #[Validate('required', as: 'Id del eickect',  message: 'El :attribute Es Obligatorio')]
    public $ticket_id;
    #[Validate('required', as: 'Id del agente',  message: 'El :attribute Es Obligatorio')]
    public $agente_id;
    #[Validate('required', as: 'Descripción',  message: 'La :attribute Es Obligatorio')]
    public $descripcion;
    #[Validate('required', as: 'Monto',  message: 'El :attribute Es Obligatorio')]
    public $monto;

    public $editId = null;
    public ?Viatico $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'ticket_id' => $this->ticket_id,
            'agente_id' => $this->agente_id,
            'descripcion' => $this->descripcion,
            'monto' => $this->monto,
        ];

        $resp = ViaticoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setViatico(?Viatico $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->ticket_id = $modelItem->ticket_id;
        $this->agente_id = $modelItem->agente_id;
        $this->descripcion = $modelItem->descripcion;
        $this->monto = $modelItem->monto;
    }
}

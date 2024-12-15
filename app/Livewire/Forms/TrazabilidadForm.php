<?php

namespace App\Livewire\Forms;

use App\Models\Trazabilidad;
use App\Services\TrazabilidadServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TrazabilidadForm extends Form
{
    #[Validate('required', as: 'Nombre del ticket',  message: 'El :attribute Es Obligatorio')]
    public $ticket_id;
    #[Validate('required', as: 'id del agente',  message: 'El :attribute Es Obligatorio')]
    public $agente_id;
    #[Validate('required', as: 'Comentario',  message: 'El :attribute Es Obligatorio')]
    public $comentario;

    public $editId = null;
    public ?Trazabilidad $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'ticket_id' => $this->ticket_id,
            'agente_id' => $this->agente_id,
            'comentario' => $this->comentario,
        ];

        $resp = TrazabilidadServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTrazabilidad(?Trazabilidad $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->ticket_id = $modelItem->ticket_id;
        $this->agente_id = $modelItem->agente_id;
        $this->comentario = $modelItem->comentario;
    }
}

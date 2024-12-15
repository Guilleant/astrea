<?php

namespace App\Livewire\Forms;

use App\Models\Escalamiento;
use App\Services\EscalamientoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class EscalamientoForm extends Form
{
    #[Validate('required', as: 'Id del ticket',  message: 'El :attribute Es Obligatorio')]
    public $ticket_id;
    #[Validate('required', as: 'Id del agente anterior',  message: 'El :attribute Es Obligatorio')]
    public $agente_anterior_id;
    #[Validate('required', as: 'Id del agente actual',  message: 'El :attribute Es Obligatorio')]
    public $agente_actual_id;
    public $motivoescalamiento;

    public $editId = null;
    public ?Escalamiento $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'ticket_id' => $this->ticket_id,
            'agente_anterior_id' => $this->agente_anterior_id,
            'agente_actual_id' => $this->agente_actual_id,
            'motivoescalamiento' => $this->motivoescalamiento,
        ];

        $resp = EscalamientoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setEscalamiento(?Escalamiento $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->ticket_id = $modelItem->ticket_id;
        $this->agente_anterior_id = $modelItem->agente_anterior_id;
        $this->agente_actual_id = $modelItem->agente_actual_id;
        $this->motivoescalamiento = $modelItem->motivoescalamiento;
    }
}

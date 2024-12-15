<?php

namespace App\Livewire\Forms;

use App\Models\Ticket;
use App\Services\TicketServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TicketForm extends Form
{
    #[Validate('required', as: 'Nombre del Ticket',  message: 'El :attribute Es Obligatorio')]
    public $consecutivo;
public $user_empresa_id;
public $categoria_id;
public $descripcion;
public $agente_id;
public $estado;
public $fechaCierre;

    public $editId = null;
    public ?Ticket $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'consecutivo' => $this->consecutivo,
            'user_empresa_id' => $this->user_empresa_id,
            'categoria_id' => $this->categoria_id,
            'descripcion' => $this->descripcion,
            'agente_id' => $this->agente_id,
            'estado' => $this->estado,
            'fechaCierre' => $this->fechaCierre,
        ];

        $resp = TicketServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTicket(?Ticket $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->consecutivo = $modelItem->consecutivo;
$this->user_empresa_id = $modelItem->user_empresa_id;
$this->categoria_id = $modelItem->categoria_id;
$this->descripcion = $modelItem->descripcion;
$this->agente_id = $modelItem->agente_id;
$this->estado = $modelItem->estado;
$this->fechaCierre = $modelItem->fechaCierre;
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\Ticket;
use App\Services\TicketServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TicketForm extends Form
{
    public $consecutivo;
    #[Validate('required', as: 'Usuario de la empresa',  message: 'El :attribute Es Obligatorio')]
    public $user_empresa_id;
    #[Validate('required', as: 'Categoría del ticket',  message: 'La :attribute Es Obligatoria')]
    public $categoria_id;
    #[Validate('required', as: 'Descripción del Ticket',  message: 'La :attribute Es Obligatoria')]
    public $descripcion;
    public $agente_id;
    public $estado;
    public $fechaCierre;
    public $file;

    public $editId = null;
    public ?Ticket $modelItem = null;

    public $isUploading;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'consecutivo' => TicketServices::consecutivo($this->categoria_id),
            'user_empresa_id' => $this->user_empresa_id,
            'categoria_id' => $this->categoria_id,
            'descripcion' => $this->descripcion,
            'estado' => 'Abierto',
            'file' => $this->file,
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
    }
}

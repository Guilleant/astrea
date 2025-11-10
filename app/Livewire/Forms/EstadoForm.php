<?php

namespace App\Livewire\Forms;

use App\Models\Estado;
use App\Services\EstadoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class EstadoForm extends Form
{
    #[Validate('required', as: 'Nombre del Estado',  message: 'El :attribute Es Obligatorio')]
    public $nombre;
    public $diasrespuesta = 3;

    public $editId = null;
    public ?Estado $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
            'diasrespuesta' => $this->diasrespuesta,
        ];

        $resp = EstadoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setEstado(?Estado $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
        $this->diasrespuesta = $modelItem->diasrespuesta;
    }
}

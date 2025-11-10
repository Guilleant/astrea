<?php

namespace App\Livewire\Forms;

use App\Models\Tipovalor;
use App\Services\TipovalorServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class TipovalorForm extends Form
{
    #[Validate('required', as: 'Nombre del Tipovalor',  message: 'El :attribute Es Obligatorio')]
    public $nombre;

    public $editId = null;
    public ?Tipovalor $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
        ];

        $resp = TipovalorServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setTipovalor(?Tipovalor $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
    }
}

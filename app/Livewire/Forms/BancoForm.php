<?php

namespace App\Livewire\Forms;

use App\Models\Banco;
use App\Services\BancoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class BancoForm extends Form
{
    #[Validate('required', as: 'Nombre del Banco',  message: 'El :attribute Es Obligatorio')]
    public $nombre;

    public $editId = null;
    public ?Banco $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
        ];

        $resp = BancoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setBanco(?Banco $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\CategoriaAgente;
use App\Services\CategoriaAgenteServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CategoriaAgenteForm extends Form
{
    #[Validate('required', as: 'Nombre del CategoriaAgente',  message: 'El :attribute Es Obligatorio')]
    public $categoria_id;
    #[Validate('required', as: 'Nombre del agente',  message: 'El :attribute Es Obligatorio')]
    public $agente_id;

    public $editId = null;
    public ?CategoriaAgente $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'categoria_id' => $this->categoria_id,
            'agente_id' => $this->agente_id,
        ];

        $resp = CategoriaAgenteServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setCategoriaAgente(?CategoriaAgente $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->categoria_id = $modelItem->categoria_id;
        $this->agente_id = $modelItem->agente_id;
    }
}

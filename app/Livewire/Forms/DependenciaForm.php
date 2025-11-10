<?php

namespace App\Livewire\Forms;

use App\Models\Dependencia;
use App\Services\DependenciasServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class DependenciaForm extends Form
{
    #[Validate('required', as: 'Nombre del Dependencia',  message: 'El :attribute Es Obligatorio')]
    public $entidad_id;
    public $user_id;

    public $editId = null;
    public ?Dependencia $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'entidad_id' => $this->entidad_id,
            'user_id' => $this->user_id,
        ];

        $resp = DependenciasServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setDependencia(?Dependencia $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->entidad_id = $modelItem->entidad_id;
        $this->user_id = $modelItem->user_id;
    }
}

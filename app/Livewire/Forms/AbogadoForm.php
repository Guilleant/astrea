<?php

namespace App\Livewire\Forms;

use App\Models\Abogado;
use App\Services\AbogadoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class AbogadoForm extends Form
{
    #[Validate('required', as: 'Nombre del Abogado',  message: 'El :attribute Es Obligatorio')]
    public $dependencia_id;
    public $user_id;
    public $tipodocumento_id;
    public $numeroidentificacion;
    public $telefono;

    public $editId = null;
    public ?Abogado $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'dependencia_id' => $this->dependencia_id,
            'user_id' => $this->user_id,
            'tipodocumento_id' => $this->tipodocumento_id,
            'numeroidentificacion' => $this->numeroidentificacion,
            'telefono' => $this->telefono,
        ];

        $resp = AbogadoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setAbogado(?Abogado $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->dependencia_id = $modelItem->dependencia_id;
        $this->user_id = $modelItem->user_id;
        $this->tipodocumento_id = $modelItem->tipodocumento_id;
        $this->numeroidentificacion = $modelItem->numeroidentificacion;
        $this->telefono = $modelItem->telefono;
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\Grupo;
use App\Services\GrupoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class GrupoForm extends Form
{
    #[Validate('required', as: 'Nombre del Grupo',  message: 'El :attribute Es Obligatorio')]
    public $descripcion;
    public $grupo_id;
    public $nombre;
    public $tipo = "Arrendatario";

    public $editId = null;
    public ?Grupo $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'descripcion' => $this->descripcion,
            'grupo_id' => $this->grupo_id,
            'nombre' => $this->nombre,
            'tipo' => $this->tipo,
        ];

        $resp = GrupoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setGroupId($id)
    {
        $this->grupo_id = $id;
    }

    public function setGrupo(?Grupo $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->descripcion = $modelItem->descripcion;
        $this->grupo_id = $modelItem->grupo_id;
        $this->nombre = $modelItem->nombre;
        $this->tipo = $modelItem->tipo;
    }
}

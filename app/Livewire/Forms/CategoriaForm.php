<?php

namespace App\Livewire\Forms;

use App\Models\Categoria;
use App\Services\CategoriaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CategoriaForm extends Form
{
    #[Validate('required', as: 'Nombre del Categoria',  message: 'El :attribute Es Obligatorio')]
    public $nombre;
    public $descripcion;
    public $categoria_id;

    public $editId = null;
    public ?Categoria $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'categoria_id' => $this->categoria_id,
        ];

        $resp = CategoriaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setCategoriaId($id)
    {
        $this->categoria_id = $id;
    }

    public function setCategoria(?Categoria $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
        $this->descripcion = $modelItem->descripcion;
        $this->categoria_id = $modelItem->categoria_id;
    }
}

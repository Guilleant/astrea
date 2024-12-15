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
    #[Validate('required', as: 'Descripcion',  message: 'La :attribute Es Obligatorio')]    
    public $descripcion;
    public $tiempo;
    public $unidad;

    public $editId = null;
    public ?Categoria $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'tiempo' => $this->tiempo,
            'unidad' => $this->unidad,
        ];

        $resp = CategoriaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setCategoria(?Categoria $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
        $this->descripcion = $modelItem->descripcion;
        $this->tiempo = $modelItem->tiempo;
        $this->unidad = $modelItem->unidad;
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\Empresa;
use App\Services\EmpresaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class EmpresaForm extends Form
{
    #[Validate('required', as: 'Nombre del Empresa',  message: 'El :attribute Es Obligatorio')]
    public $nombre;
    #[Validate('required', as: 'Dirección',  message: 'La :attribute Es Obligatoria')]
    public $direccion;
    public $telefono;
    #[Validate('required', as: 'Ciudad',  message: 'La :attribute Es Obligatoria')]
    public $ciudad_id;

    public $editId = null;
    public ?Empresa $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
            'direccion' => $this->direccion,
            'telefono' => $this->telefono,
            'ciudad_id' => $this->ciudad_id,
        ];

        $resp = EmpresaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setEmpresa(?Empresa $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
        $this->direccion = $modelItem->direccion;
        $this->telefono = $modelItem->telefono;
        $this->ciudad_id = $modelItem->ciudad_id;
    }
}

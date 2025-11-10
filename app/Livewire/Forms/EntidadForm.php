<?php

namespace App\Livewire\Forms;

use App\Models\Entidad;
use App\Services\EntidadServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class EntidadForm extends Form
{
    #[Validate('required', as: 'Nombre del Entidad',  message: 'El :attribute Es Obligatorio')]
    public $nit;
public $nombre;
public $direccion;
public $telefono;
public $email;

    public $editId = null;
    public ?Entidad $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nit' => $this->nit,
'nombre' => $this->nombre,
'direccion' => $this->direccion,
'telefono' => $this->telefono,
'email' => $this->email,
        ];

        $resp = EntidadServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setEntidad(?Entidad $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nit = $modelItem->nit;
$this->nombre = $modelItem->nombre;
$this->direccion = $modelItem->direccion;
$this->telefono = $modelItem->telefono;
$this->email = $modelItem->email;
    }
}

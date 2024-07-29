<?php

namespace App\Livewire\Forms;

use App\Models\Propietarioarrendatario;
use App\Services\PropietarioarrendatarioServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class PropietarioarrendatarioForm extends Form
{
    #[Validate('required', as: 'Nombre del Propietarioarrendatario',  message: 'El :attribute Es Obligatorio')]
    public $tipoidentificacion_id;
    #[Validate('required', as: 'Identificación del Propietarioarrendatario',  message: 'El :attribute Es Obligatorio')]
    public $nroidentificacion;
    #[Validate('required', as: 'Razón Social del Propietarioarrendatario',  message: 'El :attribute Es Obligatorio')]
    public $razonsocial;
    // string validation
    public $direccion;
    #[Validate('required', as: 'Teléfono del Propietarioarrendatario',  message: 'El :attribute Es Obligatorio')]
    public $telefono;
    #[Validate('required', as: 'Email del Propietarioarrendatario',  message: 'El :attribute Es Obligatorio')]
    public $email;
    public $grupo_id;
    #[Validate('required', as: 'Tipo del Propietarioarrendatario',  message: 'El :attribute Es Obligatorio')]
    public $tipo;
    public $user_id;

    public $editId = null;
    public ?Propietarioarrendatario $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'tipoidentificacion_id' => $this->tipoidentificacion_id,
            'nroidentificacion' => $this->nroidentificacion,
            'razonsocial' => $this->razonsocial,
            'direccion' => $this->direccion,
            'telefono' => $this->telefono,
            'email' => $this->email,
            'grupo_id' => $this->grupo_id,
            'tipo' => $this->tipo,
            'user_id' => $this->user_id,
        ];

        $resp = PropietarioarrendatarioServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setPropietarioarrendatario(?Propietarioarrendatario $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->tipoidentificacion_id = $modelItem->tipoidentificacion_id;
        $this->nroidentificacion = $modelItem->nroidentificacion;
        $this->razonsocial = $modelItem->razonsocial;
        $this->direccion = $modelItem->direccion;
        $this->telefono = $modelItem->telefono;
        $this->email = $modelItem->email;
        $this->grupo_id = $modelItem->grupo_id;
        $this->tipo = $modelItem->tipo;
        $this->user_id = $modelItem->user_id;
    }
}

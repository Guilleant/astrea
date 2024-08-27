<?php

namespace App\Livewire\Forms;

use App\Models\Resena;
use App\Services\ResenaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ResenaForm extends Form
{
    #[Validate('required', as: 'Nombre del Resena',  message: 'El :attribute Es Obligatorio')]
    public $descripcion;

    #[Validate('numeric|min:0|max:5', as: 'Atributo estrellas', message: [
        'numeric' => 'El :attribute debe ser un número.',
        'min' => 'El :attribute no puede ser menor que 0.',
        'max' => 'El :attribute no puede ser mayor que 5.'
    ])]
    public $estrellas;

    #[Validate('required', as: 'Campo habitacion',  message: 'El :attribute Es Obligatorio')]
    public $habitacion_id;

    public $inmueble_id;

    #[Validate('required', as: 'Nombre del propietarioarrendatario',  message: 'El :attribute Es Obligatorio')]
    public $propietarioarrendatario_id;

    public $editId = null;
    public ?Resena $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'descripcion' => $this->descripcion,
            'estrellas' => $this->estrellas,
            'habitacion_id' => $this->habitacion_id,
            'inmueble_id' => $this->inmueble_id,
            'propietarioarrendatario_id' => $this->propietarioarrendatario_id,
        ];

        $resp = ResenaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setResena(?Resena $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->descripcion = $modelItem->descripcion;
        $this->estrellas = $modelItem->estrellas;
        $this->habitacion_id = $modelItem->habitacion_id;
        $this->inmueble_id = null;
        $this->propietarioarrendatario_id = $modelItem->propietarioarrendatario_id;
    }
}

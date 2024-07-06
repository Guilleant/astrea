<?php

namespace App\Livewire\Forms;

use App\Models\Valoracion;
use App\Services\ValoracionServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ValoracionForm extends Form
{
    #[Validate('required', as: 'Nombre del Valoracion',  message: 'El :attribute Es Obligatorio')]
    public $tipovaloracion_id;
    public $descripcion;
    #[Validate('required', as: 'Nombre del Valoracion',  message: 'El :attribute Es Obligatorio')]
    public $valoracion;
    public $habitacion_id;

    public $editId = null;
    public ?Valoracion $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'tipovaloracion_id' => $this->tipovaloracion_id,
            'descripcion' => $this->descripcion,
            'valoracion' => $this->valoracion,
            'habitacion_id' => $this->habitacion_id,
        ];

        $resp = ValoracionServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setValoracion(?Valoracion $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->tipovaloracion_id = $modelItem->tipovaloracion_id;
        $this->descripcion = $modelItem->descripcion;
        $this->valoracion = $modelItem->valoracion;
        $this->habitacion_id = $modelItem->habitacion_id;
    }
}

<?php

namespace App\Livewire\Forms;

use App\Models\contrato;
use App\Models\Habitacion;
use App\Services\CaracteristicasinmueblehabitacionServices;
use App\Services\DocumentocontratoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class CaracteristicasinmueblehabitacionForm extends Form
{
    #[Validate('required', as: 'Habitación',  message: 'El :attribute Es Obligatorio')]
    public $habitacion_id;
    #[Validate('required', as: 'Característica',  message: 'El :attribute Es Obligatorio')]
    public $caracteristica_id;
    public $descripcion;

    public $editId = null;
    // public ?Documentocontrato $modelItem = null;

    public $tienecaracteristicas = [];
    public $descripcions = [];

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'habitacion_id' => $this->habitacion_id,
            'caracteristica_id' => $this->caracteristica_id,
            'descripcion' => $this->descripcion,
        ];

        $resp = CaracteristicasinmueblehabitacionServices::upsert($data);

        $this->reset('caracteristica_id');

        return $resp;
    }

    public function setHabitacion(?Habitacion $modelItem = null)
    {
        $this->habitacion_id = $modelItem->id;
    }
}

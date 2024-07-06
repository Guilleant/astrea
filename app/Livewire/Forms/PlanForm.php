<?php

namespace App\Livewire\Forms;

use App\Models\Plan;
use App\Services\PlanServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class PlanForm extends Form
{
    #[Validate('required', as: 'Nombre del plan',  message: 'El :attribute Es Obligatorio')]
    public $nombre;
    public $descripcion;
    #[Validate('required', as: 'Valor Quincenal del plan',  message: 'El :attribute Es Obligatorio')]
    public $valor15dias;
    #[Validate('required', as: 'Valor Mensual del plan',  message: 'El :attribute Es Obligatorio')]
    public $valormes;
    #[Validate('required|integer', as: 'Mínimo de Habitaciones del plan',  message: 'El :attribute Es Obligatorio')]
    public $minhabitaciones;
    #[Validate('required|integer|gte:minhabitaciones', as: 'Mínimo de Habitaciones del plan',  message: [
        'required' => 'El :attribute es obligatorio.',
        'integer' => 'El :attribute debe ser un número entero.',
        'gte' => 'El :attribute debe ser mayor o igual al mínimo de habitaciones.'
    ])]
    public $maxhabitaciones;
    public $retomar;

    public $editId = null;
    public ?Plan $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'valor15dias' => $this->valor15dias,
            'valormes' => $this->valormes,
            'minhabitaciones' => $this->minhabitaciones,
            'maxhabitaciones' => $this->maxhabitaciones,
            'retomar' => $this->retomar,
        ];

        $resp = PlanServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setPlan(?Plan $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->nombre = $modelItem->nombre;
        $this->descripcion = $modelItem->descripcion;
        $this->valor15dias = $modelItem->valor15dias;
        $this->valormes = $modelItem->valormes;
        $this->minhabitaciones = $modelItem->minhabitaciones;
        $this->maxhabitaciones = $modelItem->maxhabitaciones;
        $this->retomar = $modelItem->retomar;
    }

    public function setRetomar($idretomar)
    {
        $this->retomar = $idretomar;
    }
}

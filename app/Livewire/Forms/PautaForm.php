<?php

namespace App\Livewire\Forms;

use App\Models\Pauta;
use App\Services\PautaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class PautaForm extends Form
{
    #[Validate('required', as: 'Nombre del Pauta',  message: 'El :attribute Es Obligatorio')]
    public $estado;
    public $plan_id;
    public $dias;
    public $fechaInicio;
    public $fechaFin;
    public $valorPagado;

    public $editId = null;
    public ?Pauta $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'estado' => $this->estado,
            'plan_id' => $this->plan_id,
            'dias' => $this->dias,
            'fechaInicio' => $this->fechaInicio,
            'fechaFin' => $this->fechaFin,
            'valorPagado' => $this->valorPagado,
        ];

        $resp = PautaServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setPauta(?Pauta $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->estado = $modelItem->estado;
        $this->plan_id = $modelItem->plan_id;
        $this->dias = $modelItem->dias;
        $this->fechaInicio = $modelItem->fechaInicio;
        $this->fechaFin = $modelItem->fechaFin;
        $this->valorPagado = $modelItem->valorPagado;
    }
}

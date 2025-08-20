<?php

namespace App\Livewire\Forms;

use App\Models\Solicitante;
use App\Services\SolicitanteServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class SolicitanteForm extends Form
{
    #[Validate('required', as: 'Nombre del Solicitante',  message: 'El :attribute Es Obligatorio')]
    public $tipoidentificacion_id;
    public $nroIdentificacion;
    public $nombreSolicitante;
    public $ultimaDireccionSolicitante;

    public $editId = null;
    public ?Solicitante $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'tipoidentificacion_id' => $this->tipoidentificacion_id,
            'nroIdentificacion' => $this->nroIdentificacion,
            'nombreSolicitante' => $this->nombreSolicitante,
            'ultimaDireccionSolicitante' => $this->ultimaDireccionSolicitante,
        ];

        $resp = SolicitanteServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setSolicitante(?Solicitante $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->tipoidentificacion_id = $modelItem->tipoidentificacion_id;
        $this->nroIdentificacion = $modelItem->nroIdentificacion;
        $this->nombreSolicitante = $modelItem->nombreSolicitante;
        $this->ultimaDireccionSolicitante = $modelItem->ultimaDireccionSolicitante;
    }
}

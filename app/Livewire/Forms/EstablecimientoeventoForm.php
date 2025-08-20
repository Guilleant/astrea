<?php

namespace App\Livewire\Forms;

use App\Models\Establecimientoevento;
use App\Services\EstablecimientoeventoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class EstablecimientoeventoForm extends Form
{
    #[Validate('required', as: 'Nombre del Establecimientoevento',  message: 'El :attribute Es Obligatorio')]
    public $razonSocial_Evento;
    public $tipoidentificacion_id;
    public $identificacionRepresentante;
    public $nombreRepresentante;
    public $direccionEstablecimiento_Evento;

    public $editId = null;
    public ?Establecimientoevento $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'razonSocial_Evento' => $this->razonSocial_Evento,
            'tipoidentificacion_id' => $this->tipoidentificacion_id,
            'identificacionRepresentante' => $this->identificacionRepresentante,
            'nombreRepresentante' => $this->nombreRepresentante,
            'direccionEstablecimiento_Evento' => $this->direccionEstablecimiento_Evento,
        ];

        $resp = EstablecimientoeventoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setEstablecimientoevento(?Establecimientoevento $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->razonSocial_Evento = $modelItem->razonSocial_Evento;
        $this->tipoidentificacion_id = $modelItem->tipoidentificacion_id;
        $this->identificacionRepresentante = $modelItem->identificacionRepresentante;
        $this->nombreRepresentante = $modelItem->nombreRepresentante;
        $this->direccionEstablecimiento_Evento = $modelItem->direccionEstablecimiento_Evento;
    }
}

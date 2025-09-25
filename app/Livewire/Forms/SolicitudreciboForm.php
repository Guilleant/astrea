<?php

namespace App\Livewire\Forms;

use App\Models\Solicitudrecibo;
use App\Services\SolicitudreciboServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class SolicitudreciboForm extends Form
{
    #[Validate('required', as: 'Nombre del Solicitudrecibo',  message: 'El :attribute Es Obligatorio')]
    public $tipoSolicitud;
    public $solicitante_id;
    #[Validate('required', as: 'Teléfono de notificación',  message: 'El :attribute Es Obligatorio')]
    public $telefonoNotificacion;
    #[Validate('required', as: 'Correo electrónico para notificacioón',  message: 'El :attribute Es Obligatorio')]
    public $correoNotificacion;
    public $observaciones;

    public $editId = null;
    public ?Solicitudrecibo $modelItem = null;

    #[Validate('required_without:solicitante_id', as: 'Tipo de Identificación del solicitante',  message: 'El :attribute Es Obligatoria')]
    public $tipoidentificacion_id2;
    #[Validate('required_without:solicitante_id', as: 'Numero de identificación del solciitante',  message: 'El :attribute Es Obligatoria')]
    public $nroIdentificacion;
    #[Validate('required_without:solicitante_id', as: 'Nombre del solicitante',  message: 'El :attribute Es Obligatoria')]
    public $nombreSolicitante;
    #[Validate('required_without:solicitante_id', as: 'Ultima dirección',  message: 'La :attribute Es Obligatoria')]
    public $ultimaDireccionSolicitante;

    public function save()
    {
        $this->tipoSolicitud = 'Uso de Suelo';

        $this->validate();

        $data = [
            'id' => $this->editId,
            'tipoSolicitud' => $this->tipoSolicitud,
            'solicitante_id' => $this->solicitante_id,
            'telefonoNotificacion' => $this->telefonoNotificacion,
            'correoNotificacion' => $this->correoNotificacion,
            'observaciones' => $this->observaciones,
            'tipoidentificacion_id2' => $this->tipoidentificacion_id2,
            'nroIdentificacion' => $this->nroIdentificacion,
            'nombreSolicitante' => $this->nombreSolicitante,
            'ultimaDireccionSolicitante' => $this->ultimaDireccionSolicitante,
        ];

        $resp = SolicitudreciboServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setSolicitudrecibo(?Solicitudrecibo $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->tipoSolicitud = $modelItem->tipoSolicitud;
        $this->solicitante_id = $modelItem->solicitante_id;
        $this->telefonoNotificacion = $modelItem->telefonoNotificacion;
        $this->correoNotificacion = $modelItem->correoNotificacion;
        $this->observaciones = $modelItem->observaciones;
    }
}

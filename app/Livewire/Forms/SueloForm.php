<?php

namespace App\Livewire\Forms;

use App\Models\Suelo;
use App\Services\SueloServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class SueloForm extends Form
{
    #[Validate('required', as: 'Archivo', message: 'El :attribute es requerido. Al menos un archivo debe ser cargado.')]
    public $file = [];

    #[Validate('required', as: 'Tipo de Solicitud',  message: 'El :attribute Es Obligatorio')]
    public $tipoSolicitud;
    // #[Validate('required', as: 'Establecimiento',  message: 'El :attribute Es Obligatorio')]
    public $establecimientoEvento_id;
    // #[Validate('required', as: 'Solicitante',  message: 'El :attribute Es Obligatorio')]
    public $solicitante_id;
    #[Validate('required', as: 'Predio',  message: 'El :attribute Es Obligatorio')]
    public $predio_id;
    #[Validate('required', as: 'Teléfono de notificación',  message: 'El :attribute Es Obligatorio')]
    public $telefonoNotificacion;
    #[Validate('required', as: 'Correo electrónico para notificacioón',  message: 'El :attribute Es Obligatorio')]
    public $correoNotificacion;
    #[Validate('required', as: 'Objetivo',  message: 'El :attribute Es Obligatorio')]
    public $objetivo;
    #[Validate('required', as: 'Pretención',  message: 'La :attribute Es Obligatoria')]
    public $pretenciones;

    public $editId = null;
    public ?Suelo $modelItem = null;

    // Nombres de los campos adicionales
    #[Validate('required_without:establecimientoEvento_id', as: 'Razón Socual/Evente',  message: 'La :attribute Es Obligatoria')]
    public $razonSocial_Evento;
    #[Validate('required_without:establecimientoEvento_id', as: 'Tipo de Identificacipón del representante',  message: 'El :attribute Es Obligatoria')]
    public $tipoidentificacion_id;
    #[Validate('required_without:establecimientoEvento_id', as: 'Identificación del representante',  message: 'La :attribute Es Obligatoria')]
    public $identificacionRepresentante;
    #[Validate('required_without:establecimientoEvento_id', as: 'Nombre del representante',  message: 'EL :attribute Es Obligatoria')]
    public $nombreRepresentante;
    #[Validate('required_without:establecimientoEvento_id', as: 'Dirección del representante',  message: 'La :attribute Es Obligatoria')]
    public $direccionEstablecimiento_Evento;

    #[Validate('required_without:solicitante_id', as: 'Tipo de Identificación del solicitante',  message: 'El :attribute Es Obligatoria')]
    public $tipoidentificacion_id2;
    #[Validate('required_without:solicitante_id', as: 'Numero de identificación del solciitante',  message: 'El :attribute Es Obligatoria')]
    public $nroIdentificacion;
    #[Validate('required_without:solicitante_id', as: 'Nombre del solicitante',  message: 'El :attribute Es Obligatoria')]
    public $nombreSolicitante;
    #[Validate('required_without:solicitante_id', as: 'Ultima dirección',  message: 'La :attribute Es Obligatoria')]
    public $ultimaDireccionSolicitante;

    public $referenciaCatastral;

    public function rules()
    {
        return [
            'file.*' => 'file', //|mimes:pdf', //,jpg,png|max:2048',
        ];
    }

    protected function messages(): array
    {
        return [
            'file.*.file'  => 'Cada archivo debe ser un archivo válido.',
            // 'file.*.max'   => 'Cada archivo no puede superar los 2 MB.',
            // 'file.*.mimes' => 'Solo se permiten archivos en formato PDF.',
        ];
    }

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'tipoSolicitud' => $this->tipoSolicitud,
            'establecimientoEvento_id' => $this->establecimientoEvento_id,
            'solicitante_id' => $this->solicitante_id,
            'predio_id' => $this->predio_id,
            'telefonoNotificacion' => $this->telefonoNotificacion,
            'correoNotificacion' => $this->correoNotificacion,
            'objetivo' => $this->objetivo,
            'pretenciones' => $this->pretenciones,
            'razonSocial_Evento' => $this->razonSocial_Evento,
            'tipoidentificacion_id' => $this->tipoidentificacion_id,
            'identificacionRepresentante' => $this->identificacionRepresentante,
            'nombreRepresentante' => $this->nombreRepresentante,
            'direccionEstablecimiento_Evento' => $this->direccionEstablecimiento_Evento,
            'tipoidentificacion_id2' => $this->tipoidentificacion_id2,
            'nroIdentificacion' => $this->nroIdentificacion,
            'nombreSolicitante' => $this->nombreSolicitante,
            'ultimaDireccionSolicitante' => $this->ultimaDireccionSolicitante,
            'referenciaCatastral' => $this->referenciaCatastral,
            'file' => $this->file,
        ];

        $resp = SueloServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setSuelo(?Suelo $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->tipoSolicitud = $modelItem->tipoSolicitud;
        $this->establecimientoEvento_id = $modelItem->establecimientoEvento_id;
        $this->solicitante_id = $modelItem->solicitante_id;
        $this->predio_id = $modelItem->predio_id;
        $this->telefonoNotificacion = $modelItem->telefonoNotificacion;
        $this->correoNotificacion = $modelItem->correoNotificacion;
        $this->objetivo = $modelItem->objetivo;
        $this->pretenciones = $modelItem->pretenciones;
    }
}

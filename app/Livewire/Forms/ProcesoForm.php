<?php

namespace App\Livewire\Forms;

use App\Models\Proceso;
use App\Services\ProcesoServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ProcesoForm extends Form
{
    // #[Validate('required', as: 'Archivo', message: 'El :attribute es requerido. Al menos un archivo debe ser cargado.')]
    public $file = [];

    #[Validate('required', as: 'Nombre del Proceso',  message: 'El :attribute Es Obligatorio')]
    public $dependencia_id;
    #[Validate('required', as: 'Fecha del proceso',  message: 'La :attribute Es Obligatoria')]
    public $fechaproceso;
    #[Validate('required', as: 'Número del Proceso',  message: 'El :attribute Es Obligatorio')]
    public $numeroproceso;
    #[Validate('required', as: 'Link del Proceso',  message: 'El :attribute Es Obligatorio')]
    #[Validate('active_url', as: 'Link del Proceso',  message: 'El :attribute debe ser una URL válida')]
    public $link;
    #[Validate('required', as: 'Días respuesta',  message: 'La :attribute Es Obligatoria')]
    public $diasrespuesta;
    #[Validate('required', as: 'Clase de proceso',  message: 'La :attribute Es Obligatoria')]
    public $clase_id;
    #[Validate('required', as: 'Despacho',  message: 'El :attribute Es Obligatorio')]
    public $despacho_id;
    public $abogado_id;
    public $demandante_id;
    #[Validate('required', as: 'Concepto',  message: 'El :attribute Es Obligatorio')]
    public $concepto;
    public $estado_id;
    #[Validate('required', as: 'Monto',  message: 'El :attribute Es Obligatorio')]
    public $monto;
    public $cerrado;

    #[Validate('required_without:demandante_id', as: 'Número de Identificación',  message: 'El :attribute Es Obligatoria')]
    public $numeroidentificacion;
    #[Validate('required_without:demandante_id', as: 'Tipo de documento',  message: 'El :attribute Es Obligatoria')]
    public $tipodocumento_id;
    #[Validate('required_without:demandante_id', as: 'Nombre del demandante',  message: 'El :attribute Es Obligatoria')]
    public $nombre;
    public $telefono;
    public $email;

    public $editId = null;
    public ?Proceso $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'dependencia_id' => $this->dependencia_id,
            'fechaproceso' => $this->fechaproceso,
            'numeroproceso' => $this->numeroproceso,
            'link' => $this->link,
            'diasrespuesta' => $this->diasrespuesta,
            'clase_id' => $this->clase_id,
            'despacho_id' => $this->despacho_id,
            'abogado_id' => $this->abogado_id,
            'demandante_id' => $this->demandante_id,
            'numeroidentificacion' => $this->numeroidentificacion,
            'tipodocumento_id' => $this->tipodocumento_id,
            'nombre' => $this->nombre,
            'telefono' => $this->telefono,
            'email' => $this->email,
            'concepto' => $this->concepto,
            'estado_id' => $this->estado_id,
            'monto' => $this->monto,
            'cerrado' => false,
            'file' => $this->file,
        ];

        $resp = ProcesoServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setProceso(?Proceso $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->dependencia_id = $modelItem->dependencia_id;
        $this->fechaproceso = \Carbon\Carbon::parse($modelItem->fechaproceso)->format('Y-m-d');
        $this->numeroproceso = $modelItem->numeroproceso;
        $this->link = $modelItem->link;
        $this->diasrespuesta = $modelItem->diasrespuesta;
        $this->clase_id = $modelItem->clase_id;
        $this->despacho_id = $modelItem->despacho_id;
        $this->abogado_id = $modelItem->abogado_id;
        $this->demandante_id = $modelItem->demandante_id;
        $this->numeroidentificacion = $modelItem->demandante?->numeroidentificacion;
        $this->tipodocumento_id = $modelItem->demandante?->tipodocumento_id;
        $this->nombre = $modelItem->demandante?->nombre;
        $this->telefono = $modelItem->demandante?->telefono;
        $this->email = $modelItem->demandante?->email;
        $this->concepto = $modelItem->concepto;
        $this->estado_id = $modelItem->estado_id;
        $this->monto = $modelItem->monto;
        $this->cerrado = $modelItem->cerrado;
    }
}

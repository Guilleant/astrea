<?php

namespace App\Livewire\Forms;

use App\Models\Respuestasolicitud;
use App\Services\RespuestasolicitudServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RespuestasolicitudForm extends Form
{
    #[Validate('required', as: 'No tiene solicitud',  message: 'Es necesaria la solicitud para la respuesta')]
    public $suelo_id;
    public $establecimientoSN;
    #[Validate('required', as: 'Area',  message: 'El :attribute Es Obligatorio')]
    public $area_id;
    #[Validate('required', as: 'Actividad',  message: 'El :attribute Es Obligatorio')]
    public $actividadpot_id;
    #[Validate('required', as: 'Cuadro de uso',  message: 'El :attribute Es Obligatorio')]
    public $cuadroUso_id;
    public $requerimientos;
    public $notaAdicional;
    #[Validate('required', as: 'Firma de Secretaría',  message: 'La :attribute Es Obligatoria')]
    public $firmaSecretario;
    #[Validate('required', as: 'Firma de quien proyectó',  message: 'La :attribute Es Obligatoria')]
    public $firmaElabora;
    #[Validate('required', as: 'Firma de quien aprobó',  message: 'La :attribute Es Obligatoria')]
    public $firmaAprueba;

    public $editId = null;
    public ?Respuestasolicitud $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'suelo_id' => $this->suelo_id,
            'establecimientoSN' => $this->establecimientoSN,
            'area_id' => $this->area_id,
            'actividadpot_id' => $this->actividadpot_id,
            'cuadroUso_id' => $this->cuadroUso_id,
            'requerimientos' => $this->requerimientos,
            'notaAdicional' => $this->notaAdicional,
            'firmaSecretario' => $this->firmaSecretario,
            'firmaElabora' => $this->firmaElabora,
            'firmaAprueba' => $this->firmaAprueba,
        ];

        $resp = RespuestasolicitudServices::upsert($data);

        // $this->reset();

        return $resp;
    }

    public function setRespuestasolicitud(?Respuestasolicitud $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->suelo_id = $modelItem->suelo_id;
        $this->establecimientoSN = $modelItem->establecimientoSN;
        $this->area_id = $modelItem->area_id;
        $this->actividadpot_id = $modelItem->actividadpot_id;
        $this->cuadroUso_id = $modelItem->cuadroUso_id;
        $this->requerimientos = $modelItem->requerimientos;
        $this->notaAdicional = $modelItem->notaAdicional;
        $this->firmaSecretario = $modelItem->firmaSecretario;
        $this->firmaElabora = $modelItem->firmaElabora;
        $this->firmaAprueba = $modelItem->firmaAprueba;
    }
}

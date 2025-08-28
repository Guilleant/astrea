<?php

namespace App\Livewire\Forms;

use App\Models\Respuestasolicitud;
use App\Services\RespuestasolicitudServices;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Form;

class RespuestasolicitudForm extends Form
{
    #[Validate('required', as: 'No tiene solicitud',  message: 'Es necesaria la solicitud para la respuesta')]
    public $suelo_id;
    public $establecimientoSN;
    #[Validate('required', as: 'Estado',  message: 'Es necesaria el estado de la solicitud')]
    public $estado;
    #[Validate('required', as: 'Consignación',  message: 'Es necesaria la verificación de la :attribute')]
    public $nroconsignacion;
    #[Validate('required', as: 'Area',  message: 'El :attribute Es Obligatorio')]
    public $area_id;
    #[Validate('required', as: 'Actividad',  message: 'El :attribute Es Obligatorio')]
    public $actividadpot_id;
    #[Validate('required', as: 'Cuadro de uso',  message: 'El :attribute Es Obligatorio')]
    public $cuadrouso_id;
    public $requerimientos;
    public $notaAdicional;
    #[Validate('required_if:estado,Proyectado', as: 'Firma de quien proyectó',  message: 'La :attribute Es Obligatoria')]
    public $firmaElabora;
    #[Validate('required_if:estado,Revisado', as: 'Firma de quien aprobó',  message: 'La :attribute Es Obligatoria')]
    public $firmaAprueba;
    #[Validate('required_if:estado,Aprobado', as: 'Firma de Secretaría',  message: 'La :attribute Es Obligatoria')]
    public $firmaSecretario;


    public $editId = null;
    public ?Respuestasolicitud $modelItem = null;

    public function save()
    {
        $rolnotificacion = null;

        if (Auth::user()->hasRole('ProyectaSuelo')) {
            $this->firmaElabora = $this->estado == 'Proyectado' ? (Auth::user()->firma ? Auth::user()->firma->id : null) : null;
            if ($this->estado == 'Proyectado') {
                $rolnotificacion = ['RevisaSuelo'];
            }
        }

        if (Auth::user()->hasRole('RevisaSuelo')) {
            $this->firmaAprueba = $this->estado == 'Revisado' ? (Auth::user()->firma ? Auth::user()->firma->id : null) : null;
            if ($this->estado == 'Revisado') {
                $rolnotificacion = ['ApruebaSuelo'];
            } elseif ($this->estado == 'Revisar') {
                $rolnotificacion = ['ProyectaSuelo'];
            }
        }

        if (Auth::user()->hasRole('ApruebaSuelo')) {
            $this->firmaSecretario = $this->estado == 'Aprobado' ? (Auth::user()->firma ? Auth::user()->firma->id : null) : null;
            if ($this->estado == 'Revisar') {
                $rolnotificacion = ['RevisaSuelo'];
            }
        }

        $this->validate();

        $data = [
            'id' => $this->editId,
            'suelo_id' => $this->suelo_id,
            'establecimientoSN' => $this->establecimientoSN,
            'area_id' => $this->area_id,
            'actividadpot_id' => $this->actividadpot_id,
            'cuadrouso_id' => $this->cuadrouso_id,
            'requerimientos' => $this->requerimientos,
            'notaAdicional' => $this->notaAdicional,
            'firmaSecretario' => $this->firmaSecretario,
            'firmaElabora' => $this->firmaElabora,
            'firmaAprueba' => $this->firmaAprueba,
            'estado' => $this->estado,
            'nroconsignacion' => $this->nroconsignacion,
            'rolnotificacion' => $rolnotificacion,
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
        $this->establecimientoSN = $modelItem->establecimientoSN = 1 ? true : false;
        $this->area_id = $modelItem->area_id;
        $this->actividadpot_id = $modelItem->actividadpot_id;
        $this->cuadrouso_id = $modelItem->cuadrouso_id;
        $this->requerimientos = $modelItem->requerimientos;
        $this->notaAdicional = $modelItem->notaAdicional;
        $this->firmaSecretario = $modelItem->firmaSecretario;
        $this->firmaElabora = $modelItem->firmaElabora;
        $this->firmaAprueba = $modelItem->firmaAprueba;
        $this->estado = $modelItem->estado;
        $this->nroconsignacion = $modelItem->nroconsignacion;
    }
}

<?php

namespace App\Livewire;

use App\Livewire\Forms\SolicitudreciboForm;
use App\Services\SolicitanteServices;
use App\Services\TipoidentificacionServices;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Mary\Traits\Toast;

class SolicitudrecibosPublicaComponent extends Component
{
    use Toast;

    public SolicitudreciboForm $form;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    //Para controlar el modal de creación y edición
    public $openmodalcreate = false;
    public $idEdit = null;
    public $idmodalcreate;

    public $idGalería;
    public $idFileInput;

    public function openModalCreate($id = null)
    {
        $this->idEdit = $id;
        $this->openmodalcreate = true;
        $this->idmodalcreate = uniqid();
    }
    //Fin Para controlar el modal de creación y edición

    public function mount() {}

    #[Layout('components.layouts.publica')]
    public function render()
    {
        $tipos = [['id' => 'Nuevo', 'name' => 'Nuevo'], ['id' => 'Renovación', 'name' => 'Renovación']];
        $tiposidentificacion = TipoidentificacionServices::allselect();

        $this->idGalería = uniqid();
        $this->idFileInput = uniqid();

        return view('livewire.solicitudrecibos-publica-component', compact('tipos', 'tiposidentificacion'));
    }

    public function save()
    {
        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado.\n" . $resp->getData()->message, position: 'toast-bottom');
            $this->form->reset();
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }
    }

    public function updated($property)
    {
        if ($property === 'form.nroIdentificacion') {
            $nroIdentificacion = $this->form->nroIdentificacion;

            // Solo actualiza solicitante_id, no modifica nroIdentificacion
            $solicitante = SolicitanteServices::getByNroIdentificacion($nroIdentificacion);

            $this->form->solicitante_id = null;
            $this->form->tipoidentificacion_id2 = null;
            $this->form->nombreSolicitante = null;
            $this->form->ultimaDireccionSolicitante = null;

            if ($solicitante) {
                $this->form->solicitante_id = $solicitante->id;
                $this->form->tipoidentificacion_id2 = $solicitante->tipoidentificacion_id;
                $this->form->nombreSolicitante = $solicitante->nombreSolicitante;
                $this->form->ultimaDireccionSolicitante = $solicitante->ultimaDireccionSolicitante;
            }
        } elseif ($property === 'form.referenciaCatastral') {
            $this->actualizarPredio();
        }
    }
}

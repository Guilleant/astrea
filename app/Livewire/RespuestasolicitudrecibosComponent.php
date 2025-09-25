<?php

namespace App\Livewire;

use App\Livewire\Forms\RespuestasolicitudreciboForm;
use App\Services\RespuestasolicitudreciboServices;
use App\Services\SolicitudreciboServices;
use App\Utils\Globals;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Mary\Traits\Toast;

class RespuestasolicitudrecibosComponent extends Component
{
    use Toast, WithFileUploads;

    public $idrecibo = 0;
    public RespuestasolicitudreciboForm $form;

    public $estados = [];
    public $guardar;
    public $guardary;
    public $guardarz;

    public $personalWidth = Globals::W_7XL;

    public $idGalería;
    public $idFileInput;

    public function mount()
    {
        //Verificar si tiene respuesta la solicitud
        $modelItem = RespuestasolicitudreciboServices::getByReciboId($this->idrecibo);

        if ($modelItem) {
            $this->form->setRespuestasolicitudrecibo($modelItem);
        }

        RespuestasolicitudreciboServices::getEstadosPlaneacion($this->estados, $this->guardar, $this->guardary, $this->guardarz);

        $this->form->estado = $this->estados[0]['id'] ?? null;
        $this->form->solicitudrecibo_id = $this->idrecibo;
    }

    public function render()
    {
        $this->idGalería = uniqid();
        $this->idFileInput = uniqid();

        $recibo = SolicitudreciboServices::getById($this->idrecibo);
        return view('livewire.respuestasolicitudrecibos-component', compact('recibo'));
    }

    public function save()
    {
        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
            return redirect()->route('recibos');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }
    }

    public function puedeResponder($idrecibo = 0)
    {
        return SolicitudreciboServices::puedeResponder($idrecibo);
    }
}

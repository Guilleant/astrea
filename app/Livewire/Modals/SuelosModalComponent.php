<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\SueloForm;
use App\Livewire\SuelosComponent;
use App\Models\Suelo;
use App\Services\EstablecimientoeventoServices;
use App\Services\SolicitanteServices;
use App\Services\SueloServices;
use App\Services\TipoidentificacionServices;
use App\Utils\Globals;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Mary\Traits\Toast;


class SuelosModalComponent extends Component
{
    use Toast;

    public $openmodalcreatesuelo = false;
    public $personalWidth = Globals::W_4XL;

    public SueloForm $form;
    //public ?Suelo $modelItem = null;

    public $idmodalcreate;
    public $openmodalcreate = false;
    public $idEditsuelo = null;

    public $idEdit = null;

    public $establecimientos = [];

    protected $listeners = ['clienteCreado' => 'actualizar'];

    public $step = 1;

    public $publica = false;

    public function openModalCreateEst($id = null)
    {
        $this->idEdit = $id;
        $this->openmodalcreate = true;
        $this->idmodalcreate = uniqid();
    }

    public function mount($openmodalcreatesuelo, $idEditsuelo = null): void
    {
        $this->$openmodalcreatesuelo = $openmodalcreatesuelo;

        if ($idEditsuelo) {
            $modelItem = SueloServices::getById($idEditsuelo);

            if ($modelItem && $modelItem->exists) {
                $this->form->setSuelo($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
        $this->actualizar();
    }

    public function render()
    {
        $tipos = [['id' => 'Nuevo', 'name' => 'Nuevo'], ['id' => 'Renovación', 'name' => 'Renovación']];
        $tiposidentificacion = TipoidentificacionServices::allselect();
        return view('livewire.modals.suelos-modal-component', compact('tipos', 'tiposidentificacion'));
    }

    public function save()
    {
        dd($this->form);
        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->dispatch(['resetComponent']);
        $this->reset(['openmodalcreatesuelo']);
    }

    public function cancel()
    {
        $this->reset(['openmodalcreatesuelo']);
        $this->dispatch(['cancelModal'])->to(SuelosComponent::class);
    }

    public function actualizar()
    {
        $this->establecimientos = EstablecimientoeventoServices::allselect();
    }

    public function updated($property)
    {
        if ($property === 'form.establecimientoEvento_id') {
            $establecimientoId = $this->form->establecimientoEvento_id;

            // Solo actualiza razonSocial_Evento, no modifica establecimientoEvento_id
            $establecimiento = EstablecimientoeventoServices::getById($establecimientoId);

            $this->form->razonSocial_Evento = null;
            $this->form->tipoidentificacion_id = null;
            $this->form->identificacionRepresentante = null;
            $this->form->nombreRepresentante = null;
            $this->form->direccionEstablecimiento_Evento = null;

            if ($establecimiento) {
                $this->form->razonSocial_Evento = $establecimiento->razonSocial_Evento;
                $this->form->tipoidentificacion_id = $establecimiento->tipoidentificacion_id;
                $this->form->identificacionRepresentante = $establecimiento->identificacionRepresentante;
                $this->form->nombreRepresentante = $establecimiento->nombreRepresentante;
                $this->form->direccionEstablecimiento_Evento = $establecimiento->direccionEstablecimiento_Evento;
            }

            $this->actualizar();
            $this->form->establecimientoEvento_id = $establecimientoId;
        } elseif ($property === 'form.nroIdentificacion') {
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
        }
    }

    public function next()
    {
        if ($this->step < 4) {
            $this->step++;
        }
    }

    public function prev()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }
}

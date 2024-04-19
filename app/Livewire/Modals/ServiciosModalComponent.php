<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\ServicioForm;
use App\Models\Servicio;
use App\Services\ServicioServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class ServiciosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_5XL;

    public ServicioForm $form;
    public ?Servicio $servicio = null;

    public function mount($openmodalcreate, $idEdit = null)
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $servicio = ServicioServices::getById($idEdit);

            if ($servicio && $servicio->exists) {
                $this->form->setServicio($servicio);
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.servicios-modal-component');
    }

    public function save()
    {

        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->dispatch(['resetComponent']);
        $this->reset(['openmodalcreate']);
    }

    public function cancel()
    {
        $this->reset(['openmodalcreate']);
    }
}

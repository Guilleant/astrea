<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\TiposolicitudForm;
use App\Livewire\TiposolicitudsComponent;
use App\Models\Tiposolicitud;
use App\Services\TiposolicitudServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class TiposolicitudsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public TiposolicitudForm $form;
    //public ?Tiposolicitud $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = TiposolicitudServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setTiposolicitud($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.tiposolicituds-modal-component');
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
        $this->dispatch(['cancelModal'])->to(TiposolicitudsComponent::class);
    }
}

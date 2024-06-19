<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\InmuebleForm;
use App\Models\Inmueble;
use App\Services\InmuebleServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class VerInmuebleModalComponent extends Component
{
    use Toast;

    public $openmodalVer = false;
    public $personalWidth = Globals::W_7XL;

    public InmuebleForm $form;
    public ?Inmueble $modelItem = null;

    public function mount($openmodalVer, $idEdit = null): void
    {
        $this->$openmodalVer = $openmodalVer;

        if ($idEdit) {
            $modelItem = InmuebleServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setInmueble($modelItem);
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.ver-inmueble-modal-component');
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
        $this->reset(['openmodalVer']);
    }

    public function cancel()
    {
        $this->reset(['openmodalVer']);
    }
}

<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\Arrendatario.inmuebleForm;
use App\Models\Arrendatario.inmueble;
use App\Services\Arrendatario.inmuebleServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class Arrendatario.inmueblesModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_MD;

    public Arrendatario.inmuebleForm $form;
    public ?Arrendatario.inmueble $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = Arrendatario.inmuebleServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setArrendatario.inmueble($modelItem);
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.arrendatario.inmuebles-modal-component');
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

<?php

namespace App\Livewire\Modals;

use App\Livewire\EntidadsComponent;
use App\Livewire\Forms\EntidadForm;
use App\Models\Entidad;
use App\Services\EntidadServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class EntidadsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public EntidadForm $form;
    //public ?Entidad $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = EntidadServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setEntidad($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.entidads-modal-component');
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
        $this->dispatch(['cancelModal'])->to(EntidadsComponent::class);
    }
}

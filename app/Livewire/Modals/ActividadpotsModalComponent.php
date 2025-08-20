<?php

namespace App\Livewire\Modals;

use App\Livewire\ActividadpotsComponent;
use App\Livewire\Forms\ActividadpotForm;
use App\Models\Actividadpot;
use App\Services\ActividadpotServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class ActividadpotsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_5XL;

    public ActividadpotForm $form;
    //public ?Actividadpot $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = ActividadpotServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setActividadpot($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.actividadpots-modal-component');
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
        $this->dispatch(['cancelModal'])->to(ActividadpotsComponent::class);
    }
}

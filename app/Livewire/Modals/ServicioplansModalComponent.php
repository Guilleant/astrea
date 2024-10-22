<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\ServicioplanForm;
use App\Livewire\PlansComponent;
use App\Models\Servicioplan;
use App\Services\ServicioplanServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class ServicioplansModalComponent extends Component
{
    use Toast;

    public $openmodalserviciosplan = false;
    public $personalWidth = Globals::W_5XL;

    public ServicioplanForm $form;
    //public ?Servicioplan $modelItem = null;

    public $servicios = [];

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    public $idEdit;

    public function mount($openmodalserviciosplan, $idEdit = null): void
    {
        $this->$openmodalserviciosplan = $openmodalserviciosplan;

        if ($idEdit) {
            $this->form->plan_id = $idEdit;
            $this->form->setPlan($idEdit);
            $this->idEdit = $idEdit;
            // $modelItem = ServicioplanServices::getById($idEdit);

            // if ($modelItem && $modelItem->exists) {
            //     $this->form->setServicioplan($modelItem);
            // }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $this->form->setPlan($this->idEdit);
        $this->servicios = ServicioplanServices::allPlan($this->idEdit);
        return view('livewire.modals.servicioplans-modal-component');
    }

    public function save()
    {
        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }

        // $this->dispatch(['resetComponent']);
        // $this->reset(['openmodalserviciosplan']);
    }

    public function cancel()
    {
        $this->reset(['openmodalserviciosplan']);
        $this->dispatch(['cancelModal'])->to(PlansComponent::class);
    }

    // Delete action
    public function delete($id): void
    {
        $this->idDelete = $id;
        $this->openmodaldelete = true;
    }

    public function cancelDelete(): void
    {
        $this->idDelete = null;
        $this->openmodaldelete = false;
    }

    public function confirmDelete(): void
    {
        $resp = ServicioplanServices::delete($this->idDelete);

        if ($resp->getStatusCode() == 200) {
            $this->warning("Eliminado", position: 'toast-bottom');
        } else {
            $this->error("Error al Eliminar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->cancelDelete();
    }
}

<?php

namespace App\Livewire\Modals;

use App\Livewire\DemandantesComponent;
use App\Livewire\Forms\DemandanteForm;
use App\Models\Demandante;
use App\Services\DemandanteServices;
use App\Services\ValorServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class DemandantesModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public DemandanteForm $form;
    //public ?Demandante $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = DemandanteServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setDemandante($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $tipos = ValorServices::allselectByTipo('%tipo%ident%');
        return view('livewire.modals.demandantes-modal-component', compact('tipos'));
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
        $this->dispatch(['cancelModal'])->to(DemandantesComponent::class);
    }
}

<?php

namespace App\Livewire\Modals;

use App\Livewire\AgentesComponent;
use App\Livewire\Forms\AgenteForm;
use App\Models\Agente;
use App\Services\AgenteServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class AgentesModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public AgenteForm $form;
    //public ?Agente $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = AgenteServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setAgente($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.agentes-modal-component');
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
        $this->dispatch(['cancelModal'])->to(AgentesComponent::class);
    }
}

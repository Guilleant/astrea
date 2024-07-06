<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\PlanForm;
use App\Livewire\PlansComponent;
use App\Services\PlanServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class PlansModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public PlanForm $form;
    //public ?Plan $modelItem = null;

    public $retomaropciones = [
        [
            'id' => 'Si',
            'name' => 'Si'
        ],
        [
            'id' => 'No',
            'name' => 'No'
        ],
    ];

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = PlanServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setPlan($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        if (!$this->openmodalcreate) {
            $this->form->setRetomar('Si');
        } else {
            $this->form->setRetomar($this->form->retomar ? $this->form->retomar : 'Si');
        }
        return view('livewire.modals.plans-modal-component');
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
        $this->dispatch(['cancelModal'])->to(PlansComponent::class);
    }
}

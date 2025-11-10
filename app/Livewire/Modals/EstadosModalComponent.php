<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\EstadoForm;
use App\Models\Estado;
use App\Services\EstadoServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class EstadosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public EstadoForm $form;
    //public ?Estado $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = EstadoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setEstado($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.estados-modal-component');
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
        $this->dispatch(['cancelModal'])->to(EstadosComponent::class);
    }
}

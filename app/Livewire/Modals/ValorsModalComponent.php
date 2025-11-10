<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\ValorForm;
use App\Livewire\ValorsComponent;
use App\Models\Tipovalor;
use App\Models\Valor;
use App\Services\TipovalorServices;
use App\Services\ValorServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class ValorsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public ValorForm $form;
    //public ?Valor $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = ValorServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setValor($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $tipos = TipovalorServices::allselect();
        return view('livewire.modals.valors-modal-component', compact('tipos'));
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
        $this->dispatch(['cancelModal'])->to(ValorsComponent::class);
    }
}

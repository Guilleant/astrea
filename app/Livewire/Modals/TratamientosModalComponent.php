<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\TratamientoForm;
use App\Livewire\TratamientosComponent;
use App\Models\Tratamiento;
use App\Services\TratamientoServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class TratamientosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public TratamientoForm $form;
    //public ?Tratamiento $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = TratamientoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setTratamiento($modelItem);
            }
        } else {
            $this->form->colorTto = '000000';
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.tratamientos-modal-component');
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
        $this->dispatch(['cancelModal'])->to(TratamientosComponent::class);
    }
}

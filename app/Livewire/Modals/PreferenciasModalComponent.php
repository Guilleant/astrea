<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\PreferenciasForm;
use App\Models\Preferencia;
use App\Services\PreferenciaServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class PreferenciasModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_LG;

    public PreferenciasForm $form;
    public ?Preferencia $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = PreferenciaServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setPreferenciass($modelItem);
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.preferencias-modal-component');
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

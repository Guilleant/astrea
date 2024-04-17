<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\TypoValoracionForm;
use App\Models\TypoValoracion;
use App\Services\TypoValoracionServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class TypoValoracionsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_MD;

    public TypoValoracionForm $form;
    public ?TypoValoracion $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = TypoValoracionServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setTypoValoracion($modelItem);
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.typovaloracions-modal-component');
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

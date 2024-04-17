<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\TipoValoracionForm;
use App\Models\TipoValoracion;
use App\Services\TipoValoracionServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class TipoValoracionsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_MD;

    public TipoValoracionForm $form;
    public ?TipoValoracion $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = TipoValoracionServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setTipoValoracion($modelItem);
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.tipovaloracions-modal-component');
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

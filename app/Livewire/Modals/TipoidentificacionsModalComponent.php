<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\TipoidentificacionForm;
use App\Livewire\TipoidentificacionsComponent;
use App\Models\Tipoidentificacion;
use App\Services\TipoidentificacionServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class TipoidentificacionsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public TipoidentificacionForm $form;
    //public ?Tipoidentificacion $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = TipoidentificacionServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setTipoidentificacion($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.tipoidentificacions-modal-component');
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
        $this->dispatch(['cancelModal'])->to(TipoidentificacionsComponent::class);
    }
}

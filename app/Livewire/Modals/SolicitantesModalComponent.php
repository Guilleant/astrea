<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\SolicitanteForm;
use App\Livewire\SolicitantesComponent;
use App\Models\Solicitante;
use App\Services\SolicitanteServices;
use App\Services\TipoidentificacionServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class SolicitantesModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public SolicitanteForm $form;
    //public ?Solicitante $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = SolicitanteServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setSolicitante($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $tiposidentificacion = TipoidentificacionServices::allselect()->toArray();
        return view('livewire.modals.solicitantes-modal-component', compact('tiposidentificacion'));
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
        $this->dispatch(['cancelModal'])->to(SolicitantesComponent::class);
    }
}

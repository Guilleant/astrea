<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\ViaticoForm;
use App\Livewire\ViaticosComponent;
use App\Models\Viatico;
use App\Services\AgenteServices;
use App\Services\TicketServices;
use App\Services\ViaticoServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class ViaticosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public ViaticoForm $form;
    //public ?Viatico $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = ViaticoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setViatico($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $datavitcketsid = TicketServices::allviticketsid()->get();
        $dataviagentesid = AgenteServices::allviagenteid()->get();
        return view('livewire.modals.viaticos-modal-component', compact('datavitcketsid', 'dataviagentesid'));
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
        $this->dispatch(['cancelModal'])->to(ViaticosComponent::class);
    }
}

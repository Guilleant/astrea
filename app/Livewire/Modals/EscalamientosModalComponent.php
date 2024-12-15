<?php

namespace App\Livewire\Modals;

use App\Livewire\EscalamientosComponent;
use App\Livewire\Forms\EscalamientoForm;
use App\Models\Escalamiento;
use App\Services\AgenteServices;
use App\Services\EscalamientoServices;
use App\Services\TicketServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class EscalamientosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public EscalamientoForm $form;
    //public ?Escalamiento $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = EscalamientoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setEscalamiento($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $dataesticketid = TicketServices::allesticketsid()->get();
        $dataesagentesan = AgenteServices::allesagentean()->get();
        $dataesagentesac = AgenteServices::allesagenteac()->get();
        return view('livewire.modals.escalamientos-modal-component', compact('dataesticketid','dataesagentesan','dataesagentesac'));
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
        $this->dispatch(['cancelModal'])->to(EscalamientosComponent::class);
    }
}

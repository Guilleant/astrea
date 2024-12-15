<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\TicketForm;
use App\Livewire\TicketsComponent;
use App\Models\Ticket;
use App\Services\TicketServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;
use App\Services\UserEmpresaServices;
use App\Services\CategoriaServices;
use App\Services\AgenteServices;

class TicketsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public TicketForm $form;
    //public ?Ticket $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = TicketServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setTicket($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {

        $datacategoriaid = CategoriaServices::allIdsCategorias();

        $dataagenteid = AgenteServices::allIdsAgentes();

        $data = UserEmpresaServices::allIdsUserEmpresa();
        return view('livewire.modals.tickets-modal-component', compact('data', 'datacategoriaid', 'dataagenteid'));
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
        $this->dispatch(['cancelModal'])->to(TicketsComponent::class);
    }
}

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
use App\Services\EmpresaServices;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class TicketsModalComponent extends Component
{
    use Toast, WithFileUploads;

    public $openmodalcreate = false;
    public $idEdit = null;
    public $personalWidth = Globals::W_5XL;

    public TicketForm $form;
    //public ?Ticket $modelItem = null;
    public $localEmpresaId;
    public $localEmpresaIdAnterior = null;
    public $dataUsersEmpresa = [];
    public $datacategoriaid;
    public $dataagenteid;
    public $dataempresas;

    public $idIsUploading = false;
    public $idGalería;

    public function mount(): void
    {
        if ($this->idEdit) {
            $modelItem = TicketServices::getById($this->idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setTicket($modelItem);
                $emp = UserEmpresaServices::getById($modelItem->user_empresa_id);
                $this->localEmpresaIdAnterior = $emp ? $emp->empresa->id : null;
            }
        }
        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $this->datacategoriaid = CategoriaServices::allIdsCategorias();
        $this->dataagenteid = AgenteServices::allIdsAgentes();
        $this->dataempresas = EmpresaServices::allEmpresas()->get();
        $this->localEmpresaId = $this->localEmpresaIdAnterior;
        $this->updatedLocalEmpresaId();
        $this->idGalería = uniqid();
        return view('livewire.modals.tickets-modal-component');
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

    public function updatedLocalEmpresaId()
    {
        $this->dataUsersEmpresa = UserEmpresaServices::userEmpresa(null, $this->localEmpresaId)->get();
        $this->form->user_empresa_id = count($this->dataUsersEmpresa) ? $this->dataUsersEmpresa[0]->id : null;
        $this->localEmpresaIdAnterior = $this->localEmpresaId;
    }

    public function startUpload()
    {
        $this->form->isUploading = true;
        $this->idIsUploading = uniqid();
    }

    public function finishUpload()
    {
        $this->form->isUploading = false;
        $this->idIsUploading = uniqid();
    }

    public function removeFile($id)
    {
        unset($this->form->file[$id]);
    }
}

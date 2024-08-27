<?php

namespace App\Livewire\Modals;

use App\Livewire\ContratosComponent;
use App\Livewire\Forms\DocumentocontratoForm;
use App\Models\Documentocontrato;
use App\Services\ContratoServices;
use App\Services\DocumentocontratoServices;
use App\Services\DocumentoServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class DocumentocontratosModalComponent extends Component
{
    use Toast;

    public $openmodaldocumentocontrato = false;
    public $personalWidth = Globals::W_5XL;

    public DocumentocontratoForm $form;
    //public ?Documentocontrato $modelItem = null;

    public $openmodaldelete = false;
    public $idDelete = null;

    public function mount($openmodaldocumentocontrato, $idEdit = null): void
    {
        $this->$openmodaldocumentocontrato = $openmodaldocumentocontrato;

        if ($idEdit) {
            $modelItem = ContratoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setContrato($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $tiene = DocumentocontratoServices::allDocumentos($this->form->contrato_id);
        $this->form->tienedocumentos = $tiene->toArray();
        $notiene = DocumentoServices::allNoDocumentos($tiene);
        $this->llena($notiene);
        // dd($tiene, $notiene, $this->form->tienedocumentos);
        return view('livewire.modals.documentocontratos-modal-component', compact('tiene', 'notiene'));
    }

    public function save()
    {
        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }

        // $this->dispatch(['resetComponent']);
        // $this->reset(['openmodaldocumentocontrato']);
    }

    public function cancel()
    {
        $this->reset(['openmodaldocumentocontrato']);
        $this->dispatch(['cancelModal'])->to(ContratosComponent::class);
    }

    public function llena($items)
    {
        foreach ($items as $item) {
            $this->form->descripcions[$item->id] = "";
        }
    }

    // Delete action
    public function delete($id): void
    {
        $this->idDelete = $id;
        $this->openmodaldelete = true;
    }

    public function cancelDelete(): void
    {
        $this->idDelete = null;
        $this->openmodaldelete = false;
    }

    public function confirmDelete(): void
    {
        $resp = DocumentocontratoServices::delete($this->idDelete);

        if ($resp->getStatusCode() == 200) {
            $this->warning("Eliminado", position: 'toast-bottom');
        } else {
            $this->error("Error al Eliminar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->cancelDelete();
    }

    //Add acction
    public function add($idDocumento)
    {
        $this->form->documento_id = $idDocumento;
        $this->save();
    }
}

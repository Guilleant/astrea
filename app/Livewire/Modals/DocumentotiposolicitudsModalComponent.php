<?php

namespace App\Livewire\Modals;

use App\Livewire\DocumentotiposolicitudsComponent;
use App\Livewire\Forms\DocumentotiposolicitudForm;
use App\Models\Documento;
use App\Models\Documentotiposolicitud;
use App\Services\DocumentoServices;
use App\Services\DocumentotiposolicitudServices;
use App\Services\TiposolicitudServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class DocumentotiposolicitudsModalComponent extends Component
{
    use Toast;

    public $openmodalcreatedoctiposolicitud = false;
    public $personalWidth = Globals::W_XL;

    public DocumentotiposolicitudForm $form;
    //public ?Documentotiposolicitud $modelItem = null;

    public $idEdit = null;
    public $tiposolicitud;

    public function mount($openmodalcreatedoctiposolicitud, $idEdit = null): void
    {
        $this->$openmodalcreatedoctiposolicitud = $openmodalcreatedoctiposolicitud;

        if ($idEdit) {
            $this->idEdit = $idEdit;
            $this->tiposolicitud = TiposolicitudServices::getById($idEdit);
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $docstipos = DocumentotiposolicitudServices::getAllTipo($this->idEdit);
        $docstiposasignados = $docstipos->pluck('documento_id')->toArray();
        $documentos = DocumentoServices::getDocumentosLeft($docstiposasignados)->toArray();
        return view('livewire.modals.documentotiposolicituds-modal-component', compact('docstipos', 'documentos'));
    }

    // public function save()
    // {

    //     $resp = $this->form->save();

    //     if ($resp->getStatusCode() == 200) {
    //         $this->success("Guardado", position: 'toast-bottom');
    //     } else {
    //         $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
    //     }

    //     $this->dispatch(['resetComponent']);
    //     $this->reset(['openmodalcreatedoctiposolicitud']);
    // }

    public function cancel()
    {
        $this->reset(['openmodalcreatedoctiposolicitud']);
        $this->dispatch(['cancelModal'])->to(DocumentotiposolicitudsComponent::class);
    }

    public function delete($id)
    {
        DocumentotiposolicitudServices::delete($id);
        $this->render();
    }

    public function add($id)
    {
        $this->form->documento_id = $id;
        $this->form->tipoSolicitud_id = $this->idEdit;
        $this->form->activoSN = 1;
        $this->form->save();
        $this->render();
    }
}

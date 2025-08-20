<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\DocumentoentregadosueloForm;
use App\Models\Documentoentregadosuelo;
use App\Services\DocumentoentregadosueloServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class DocumentoentregadosuelosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public DocumentoentregadosueloForm $form;
    //public ?Documentoentregadosuelo $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = DocumentoentregadosueloServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setDocumentoentregadosuelo($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.documentoentregadosuelos-modal-component');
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
        $this->dispatch(['cancelModal'])->to(DocumentoentregadosueloComponent::class);
    }
}

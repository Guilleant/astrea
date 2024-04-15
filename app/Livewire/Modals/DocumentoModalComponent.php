<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\DocumentoForm;
use App\Models\Documento;
use App\Services\DocumentoServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class DocumentoModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_MD;

    public DocumentoForm $form;
    public ?Documento $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = DocumentoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setDocumento($modelItem);
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.documento-modal-component');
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

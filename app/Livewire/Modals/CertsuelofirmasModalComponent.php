<?php

namespace App\Livewire\Modals;

use App\Livewire\CertsuelofirmasComponent;
use App\Livewire\Forms\CertsuelofirmaForm;
use App\Models\Certsuelofirma;
use App\Models\Tiposolicitud;
use App\Services\CertsuelofirmaServices;
use App\Services\FirmaautorizadaServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class CertsuelofirmasModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public CertsuelofirmaForm $form;
    //public ?Certsuelofirma $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = CertsuelofirmaServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setCertsuelofirma($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $tipoSolicitudes = Tiposolicitud::select('id', 'nombreTipoSolicitud as name')->get()->toArray();
        $firmasAutorizadas = FirmaautorizadaServices::allselect()->toArray();

        return view('livewire.modals.certsuelofirmas-modal-component', compact('tipoSolicitudes', 'firmasAutorizadas'));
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
        $this->dispatch(['cancelModal'])->to(CertsuelofirmasComponent::class);
    }
}

<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\TrazabilidadForm;
use App\Livewire\TrazabilidadsComponent;
use App\Models\Trazabilidad;
use App\Services\AgenteServices;
use App\Services\TicketServices;
use App\Services\TrazabilidadServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class TrazabilidadsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public TrazabilidadForm $form;
    //public ?Trazabilidad $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = TrazabilidadServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setTrazabilidad($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $dataticketid = TicketServices::allticketsid()->get();
        $dataagentetid = AgenteServices::allagenteid()->get();
        return view('livewire.modals.trazabilidads-modal-component', compact('dataticketid', 'dataagentetid'));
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
        $this->dispatch(['cancelModal'])->to(TrazabilidadsComponent::class);
    }
}

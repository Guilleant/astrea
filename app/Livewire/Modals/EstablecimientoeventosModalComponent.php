<?php

namespace App\Livewire\Modals;

use App\Livewire\EstablecimientoeventosComponent;
use App\Livewire\Forms\EstablecimientoeventoForm;
use App\Livewire\SuelosPublicaComponent;
use App\Models\Establecimientoevento;
use App\Services\EstablecimientoeventoServices;
use App\Services\TipoidentificacionServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class EstablecimientoeventosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public EstablecimientoeventoForm $form;
    //public ?Establecimientoevento $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = EstablecimientoeventoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setEstablecimientoevento($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $tiposidentificacion = TipoidentificacionServices::allselect()->toArray();
        return view('livewire.modals.establecimientoeventos-modal-component', compact('tiposidentificacion'));
    }

    public function save()
    {

        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->dispatch(['clienteCreado'])->to(SuelosPublicaComponent::class);
        $this->dispatch(['resetComponent']);
        $this->reset(['openmodalcreate']);
    }

    public function cancel()
    {
        $this->reset(['openmodalcreate']);
        $this->dispatch(['cancelModal'])->to(EstablecimientoeventosComponent::class);
    }
}

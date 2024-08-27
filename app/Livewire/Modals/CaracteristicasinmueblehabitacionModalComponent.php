<?php

namespace App\Livewire\Modals;

use App\Livewire\CaracteristicasComponent;
use App\Livewire\Forms\CaracteristicasinmueblehabitacionForm;
use App\Models\Caracteristicasinmueblehabitacion;
use App\Services\CaracteristicaServices;
use App\Services\CaracteristicasinmueblehabitacionServices;
use App\Services\HabitacionesServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class CaracteristicasinmueblehabitacionModalComponent extends Component
{
    use Toast;

    public $openmodalcaracteristica = false;
    public $personalWidth = Globals::W_5XL;

    public CaracteristicasinmueblehabitacionForm $form;
    // public ?Caracteristica $modelItem = null;

    public $openmodaldelete = false;
    public $idDelete = null;

    public function mount($openmodalcaracteristica, $idEdit = null): void
    {
        $this->$openmodalcaracteristica = $openmodalcaracteristica;

        if ($idEdit) {
            $modelItem = HabitacionesServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setHabitacion($modelItem);
            }
        }
    }

    public function render()
    {
        $tiene = CaracteristicasinmueblehabitacionServices::allHabitacion($this->form->habitacion_id);
        $this->form->tienecaracteristicas = $tiene->toArray();
        $notiene = CaracteristicaServices::allNoHabitacion($tiene);
        $this->llena($notiene);
        return view('livewire.modals.caracteristicasinmueblehabitacion-modal-component', compact('tiene', 'notiene'));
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
        $this->reset(['form.descripcions']);
    }

    public function cancel()
    {
        $this->reset(['openmodalcaracteristica']);
        $this->dispatch(['cancelModal'])->to(CaracteristicasComponent::class);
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
        $this->reset(['form.descripcions']);
    }

    public function confirmDelete(): void
    {
        $resp = CaracteristicasinmueblehabitacionServices::delete($this->idDelete);

        if ($resp->getStatusCode() == 200) {
            $this->warning("Eliminado", position: 'toast-bottom');
        } else {
            $this->error("Error al Eliminar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->cancelDelete();
    }

    //Add acction
    public function add($idCaracteristica)
    {
        $this->form->caracteristica_id = $idCaracteristica;
        $this->form->descripcion = $this->form->descripcions[$idCaracteristica];
        $this->save();
    }
}

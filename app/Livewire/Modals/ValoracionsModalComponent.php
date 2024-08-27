<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\ValoracionForm;
use App\Livewire\HabitacionesComponent;
use App\Livewire\ValoracionsComponent;
use App\Models\Valoracion;
use App\Services\HabitacionesServices;
use App\Services\TipoValoracionServices;
use App\Services\ValoracionServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class ValoracionsModalComponent extends Component
{
    use Toast;

    public $openmodalvaloracion = false;
    public $personalWidth = Globals::W_5XL;

    public ValoracionForm $form;
    public $idHabitacion;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    public function mount($openmodalvaloracion, $idEdit = null): void
    {
        $this->$openmodalvaloracion = $openmodalvaloracion;
        // dd($idEdit);
        if ($idEdit) {
            $modelItem = HabitacionesServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setHabitacion($modelItem);
            }
        }
        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $tiene = ValoracionServices::allHabitacion($this->form->habitacion_id);
        $this->form->tienevaloraciones = $tiene->toArray();
        $notiene = TipoValoracionServices::allNoHabitacion($tiene);
        $this->llena($notiene);
        return view('livewire.modals.valoracions-modal-component', compact('tiene', 'notiene'));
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
        // $this->reset(['openmodalvaloracion']);
    }

    public function cancel()
    {
        $this->reset(['openmodalvaloracion']);
        $this->dispatch(['cancelModal'])->to(HabitacionesComponent::class);
    }

    public function getData($id)
    {
        return ValoracionServices::getByID($id);
    }

    public function llena($items)
    {
        foreach ($items as $item) {
            $this->form->descripcions[$item->id] = "";
            $this->form->valoracions[$item->id] = 0;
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
        $resp = ValoracionServices::delete($this->idDelete);

        if ($resp->getStatusCode() == 200) {
            $this->warning("Eliminado", position: 'toast-bottom');
        } else {
            $this->error("Error al Eliminar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->cancelDelete();
    }

    //Add acction
    public function add($idValoracion)
    {
        $this->form->tipovaloracion_id = $idValoracion;
        $this->form->descripcion = $this->form->descripcions[$idValoracion];
        $this->form->valoracion = $this->form->valoracions[$idValoracion];
        // $this->form->habitacion_id = $this->idHabitacion;
        $this->save();
    }
}

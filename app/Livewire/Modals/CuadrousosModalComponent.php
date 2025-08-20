<?php

namespace App\Livewire\Modals;

use App\Livewire\CuadrousosComponent;
use App\Livewire\Forms\CuadrousoForm;
use App\Services\AreaServices;
use App\Services\CuadrousoServices;
use App\Services\FichaServices;
use App\Services\TratamientoServices;
use App\Services\VigenciaServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class CuadrousosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_3XL;

    public CuadrousoForm $form;
    //public ?Cuadrouso $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = CuadrousoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setCuadrouso($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $vigencias = VigenciaServices::allselect()->toArray();
        $fichas = FichaServices::allselect()->toArray();
        $tratamientos = TratamientoServices::allselect()->toArray();
        $areas = AreaServices::allselect()->toArray();
        return view('livewire.modals.cuadrousos-modal-component', compact('vigencias', 'fichas', 'tratamientos', 'areas'));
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
        $this->dispatch(['cancelModal'])->to(CuadrousosComponent::class);
    }
}

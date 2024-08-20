<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\ResenaForm;
use App\Livewire\ResenasComponent;
use App\Services\ResenaServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class ResenasModalComponent extends Component
{
    use Toast;

    public $tipoPropietarioarrendatario;
    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public ResenaForm $form;
    public $selectOptionsHabitacion = [];
    public $propietarioarrendatarioOptions = [];

    public function __construct() {}

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = ResenaServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setResena($modelItem);
            }

            $this->selectOptionsHabitacion = array([
                'id' => $modelItem->habitacion_id,
                'name' => $modelItem->habitacion->descripcion,
            ]);

            $this->propietarioarrendatarioOptions = array([
                'id' => $modelItem->propietarioarrendatario_id,
                'name' => $modelItem->propietarioarrendatario->razonsocial,
            ]);
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        return view('livewire.modals.resenas-modal-component');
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
        $this->dispatch(['cancelModal'])->to(ResenasComponent::class);
    }
}

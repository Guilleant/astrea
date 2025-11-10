<?php

namespace App\Livewire\Modals;

use App\Livewire\DependenciasComponent;
use App\Livewire\Forms\DependenciaForm;
use App\Services\DependenciasServices;
use App\Services\EntidadServices;
use App\Services\UserServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class DependenciasModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public DependenciaForm $form;
    //public ?Dependencia $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = DependenciasServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setDependencia($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $entidades = EntidadServices::allselect(1);
        $users = UserServices::allselect();
        $this->form->entidad_id = $entidades->first()?->id;
        return view('livewire.modals.dependencias-modal-component', compact('entidades', 'users'));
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
        $this->dispatch(['cancelModal'])->to(DependenciasComponent::class);
    }
}

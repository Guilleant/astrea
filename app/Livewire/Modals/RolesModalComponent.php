<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\RoleForm;
use App\Livewire\RoleComponent;
use App\Services\RoleServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;
use Spatie\Permission\Models\Role;

class RolesModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public RoleForm $form;
    public ?Role $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $role = RoleServices::getById($idEdit);

            if ($role && $role->exists) {
                $this->form->setRole($role);
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.roles-modal-component');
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
        $this->dispatch(['cancelModal'])->to(RoleComponent::class);
    }
}

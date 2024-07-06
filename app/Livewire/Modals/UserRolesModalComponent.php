<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\UserRoleForm;
use App\Livewire\UsersComponent;
use App\Services\RoleServices;
use App\Services\UserServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;
use Spatie\Permission\Models\Role;

class UserRolesModalComponent extends Component
{
    use Toast;

    public $openmodaluserroles = false;
    public $personalWidth = Globals::W_XL;

    public UserRoleForm $form;
    //public ?UserRole $modelItem = null;

    public function mount($openmodaluserroles, $idEdit = null): void
    {
        $this->$openmodaluserroles = $openmodaluserroles;

        if ($idEdit) {
            $modelItem = UserServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setUserRole($modelItem);
            }
        }
    }

    public function render()
    {
        $allroles = $this->form->getUserRoles();
        $rolesuser = isset($allroles) ? $allroles->toArray() : [];
        $roles = RoleServices::getRolesLeft($allroles);
        return view('livewire.modals.userroles-modal-component', compact('rolesuser', 'roles'));
    }

    public function cancel()
    {
        $this->reset(['openmodaluserroles']);
        $this->dispatch(['cancelModal'])->to(UsersComponent::class);
    }

    public function delete($rolename)
    {
        $this->form->modelItem->removeRole($rolename);
        $this->render();
    }

    public function add($rolename)
    {
        $this->form->modelItem->assignRole($rolename);
        $this->render();
    }
}

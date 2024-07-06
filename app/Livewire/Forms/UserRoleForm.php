<?php

namespace App\Livewire\Forms;

use App\Models\User;
use App\Services\UserRoleServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class UserRoleForm extends Form
{
    // #[Validate('required', as: 'Nombre del UserRole',  message: 'El :attribute Es Obligatorio')]
    public $rolesUser;


    public $editId = null;
    public ?User $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,

        ];

        $resp = UserRoleServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setUserRole(?User $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->getUserRoles($modelItem);
        $this->editId = $modelItem->id;
    }

    public function getUserRoles()
    {
        return isset($this->modelItem) ? $this->modelItem->roles : null;
    }
}

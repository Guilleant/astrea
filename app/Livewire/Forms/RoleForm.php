<?php

namespace App\Livewire\Forms;

use App\Services\RoleServices;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Spatie\Permission\Models\Role;

class RoleForm extends Form
{
    #[Validate('required', as: 'Nombre del Role',  message: 'El :attribute Es Obligatorio')]
    public $name;

    public $editId = null;
    public ?Role $role = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'name' => $this->name,
            'guard' => 'web'
        ];

        $resp = RoleServices::upsert($data);

        $this->reset();

        return $resp;
    }

    public function setRole(?Role $role = null)
    {
        $this->role = $role;
        $this->editId = $role->id;
        $this->name = $role->name;
    }
}

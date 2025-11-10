<?php

namespace App\Livewire\Forms;

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use App\Services\UserServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class UserDataForm extends Form
{
    #[Validate('required', as: 'Usuario',  message: 'El :attribute Es Obligatorio')]
    public $user_id;
    #[Validate('required', as: 'Empresa',  message: 'El :attribute Es Obligatorio')]
    public $empresa_id;
    #[Validate('required', as: 'Teléfono',  message: 'El :attribute Es Obligatorio')]
    public $telefono;
    public $tipoData;
    public $editId = null;
    public ?User $modelItem = null;

    public function save()
    {
        $this->validate();

        $data = [
            'id' => $this->editId,
            'user_id' => $this->user_id,
            'empresa_id' => $this->empresa_id,
            'telefono' => $this->telefono,
            'editId' => $this->editId,
            'tipoData' => $this->tipoData,
            'delete_at' => null,
        ];

        $user = UserServices::createUserData($data);

        $this->reset();

        if ($user) {
            return response()->json(['message' => 'OK'], 200);
        }

        return response()->json(['message' => 'No se pudo crear el usuario'], 500);
    }

    public function setUser(?User $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->name = $modelItem->name;
        $this->email = $modelItem->email;
        $this->space = $modelItem->type;
    }

    public function setSpaceType($idspace, $idtype = null)
    {
        $this->space = $idspace;
        // $this->type = $idtype;
    }
}

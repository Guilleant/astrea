<?php

namespace App\Livewire\Forms;

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use Livewire\Attributes\Validate;
use Livewire\Form;

class UserForm extends Form
{
    #[Validate('required', as: 'Nombre del Usuario',  message: 'El :attribute Es Obligatorio')]
    public $name;
    #[Validate('required', as: 'Email del Usuario',  message: 'El :attribute Es Obligatorio')]
    public $email;
    #[Validate('required', as: 'Password',  message: 'El :attribute Es Obligatorio')]
    public $password;
    #[Validate('required', as: 'Confirmar Password',  message: 'El :attribute Es Obligatorio')]
    public $password_confirmation;
    #[Validate('required', as: 'Entorno',  message: 'El :attribute Es Obligatorio')]
    public $space;
    #[Validate('required_if:space,Externo', as: 'Tipo',  message: 'El :attribute Es Obligatorio si el entorno es Externo')]
    public $type;

    public $editId = null;
    public ?User $modelItem = null;

    public function save()
    {
        $this->validate();

        $u = User::where('email', $this->email)->where('id', '<>', $this->editId)->first();

        if ($u) {
            return response()->json(['message' => 'Email ya se encuentra en uso.'], 404);
        }

        $data = [
            'id' => $this->editId,
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
            'space' => $this->space,
            'type' => $this->type,
            'editId' => $this->editId,
        ];

        $user = (new CreateNewUser())->create($data);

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
        $this->type = isset($modelItem->propietarioarrendatario) ? $modelItem->propietarioarrendatario->tipo : null;
    }

    public function setSpaceType($idspace, $idtype)
    {
        $this->space = $idspace;
        $this->type = $idtype;
    }
}

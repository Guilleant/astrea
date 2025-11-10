<?php

namespace App\Livewire\Forms;

use App\Models\UserEmpresa;
use App\Services\UserEmpresaServices;
use Livewire\Attributes\Validate;
use Livewire\Form;

class UserEmpresaForm extends Form
{
    #[Validate('required', as: 'Empresa',  message: 'La :attribute Es Obligatorio')]
    public $empresa_id;
    #[Validate('required', as: 'Usuario',  message: 'El :attribute Es Obligatorio')]
    public $user_id;
    #[Validate('required', as: 'Telefono ',  message: 'El :attribute Es Obligatorio')]
    public $telefono;

    public $editId = null;
    public ?UserEmpresa $modelItem = null;

    public function save()
    {
        $this->validate();
    
        $data = [
            'id' => null, // Asegúrate de que no se esté pasando un ID existente
            'empresa_id' => $this->empresa_id,
            'user_id' => $this->user_id,
            'telefono' => $this->telefono,
            'user_id' => $this->user_id, // agregar ID del usuario
        ];
    
        $resp = UserEmpresaServices::upsert($data);
    
        $this->reset();
        return $resp;
    }

    public function setUserEmpresa(?UserEmpresa $modelItem = null)
    {
        $this->modelItem = $modelItem;
        $this->editId = $modelItem->id;
        $this->user_id = $modelItem->user_id;
        $this->empresa_id = $modelItem->empresa_id;
        $this->user_id = $modelItem->user_id;
        $this->telefono = $modelItem->telefono;
    }
}

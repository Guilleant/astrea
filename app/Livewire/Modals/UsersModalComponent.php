<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\UserForm;
use App\Livewire\UsersComponent;
use App\Services\UserServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class UsersModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_3XL;

    public UserForm $form;
    //public ?User $modelItem = null;

    public $entornos = [
        [
            'id' => 'Interno',
            'name' => 'Interno'
        ],
        [
            'id' => 'Externo',
            'name' => 'Externo'
        ],
    ];

    public $tipos = [
        [
            'id' => 'Arrendatario',
            'name' => 'Arrendatario'
        ],
        [
            'id' => 'Propietario',
            'name' => 'Propietario'
        ],
        [
            'id' => 'Pautar',
            'name' => 'Pautar'
        ],
    ];

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = UserServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setUser($modelItem);
            }
        }
        // else {
        //     //Iniciar valores por defecto de los campos del form
        //     $this->form->setSpaceType('Interno',  'Interno');
        // }
    }

    public function render()
    {
        if (!$this->openmodalcreate) {
            $this->form->setSpaceType('Interno',  'Interno');
        } else {
            $this->form->setSpaceType($this->form->space ?? null, $this->form->type ?? null);
        }

        return view('livewire.modals.users-modal-component');
    }

    public function save()
    {
        dd($this->form->space);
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
        // $this->dispatch(['cancelModal'])->to(UsersComponent::class);
    }
}

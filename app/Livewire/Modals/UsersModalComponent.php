<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\UserForm;
use App\Livewire\UsersComponent;
use App\Services\EmpresaServices;
use App\Services\UserServices;
use App\Utils\Globals;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Mary\Traits\Toast;


class UsersModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_3XL;
    public $idEdit = null;

    public UserForm $form;
    //public ?User $modelItem = null;

    public $entornos = [];
    public $space = null;

    public $tipos = [];
    public $type = null;

    public $empresas = null;

    public function mount() //$openmodalcreate, $idEdit = null): void
    {
        if (Auth::user()->hasRole('Super')) {
            $this->entornos = [
                [
                    'id' => 'Interno',
                    'name' => 'Interno'
                ],
                [
                    'id' => 'Externo',
                    'name' => 'Externo'
                ],
            ];
        } else {
            $this->entornos = [
                [
                    'id' => 'Externo',
                    'name' => 'Externo'
                ],
            ];
        }

        // $this->form->space = $this->entornos[0]['id'];
        // $this->updatedFormSpace();

        if ($this->idEdit) {
            $modelItem = UserServices::getById($this->idEdit);
            if ($modelItem && $modelItem->exists) {
                $this->form->setUser($modelItem);
            }
        }
    }

    public function render()
    {
        if ($this->idEdit) {
            //     $this->form->setSpaceType('Interno',  'Ninguno');
            // } else {
            // $this->form->setSpaceType($this->form->space2 ?? null, $this->form->type2 ?? null);
            $this->form->space = $this->form->space2;
            $this->updatedFormSpace();
            $this->form->type = $this->form->type2;
        }
        return view('livewire.modals.users-modal-component');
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
        // $this->dispatch(['cancelModal'])->to(UsersComponent::class);
    }

    public function updatedFormSpace()
    {
        if (Auth::user()->hasRole('Super')) {
            if ($this->form->space == 'Externo') {
                $this->tipos = [
                    [
                        'id' => 'Ninguno',
                        'name' => 'Ninguno'
                    ],
                    [
                        'id' => 'Administrador',
                        'name' => 'Administrador'
                    ],
                    [
                        'id' => 'Usuario',
                        'name' => 'Usuario'
                    ],
                ];
            } else {

                $this->tipos = [
                    [
                        'id' => 'Ninguno',
                        'name' => 'Ninguno'
                    ],
                    [
                        'id' => 'Super',
                        'name' => 'Super'
                    ],
                    [
                        'id' => 'Administrador',
                        'name' => 'Administrador'
                    ],
                    [
                        'id' => 'Agente',
                        'name' => 'Agente'
                    ],
                ];
            }
        }

        $this->form->type = $this->tipos[0]['id'];
    }
}

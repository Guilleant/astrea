<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\UserDataForm;
use App\Services\AgenteServices;
use App\Services\EmpresaServices;
use App\Services\UserEmpresaServices;
use App\Services\UserServices;
use App\Utils\Globals;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Mary\Traits\Toast;


class UserdataModalComponent extends Component
{
    use Toast;

    public $openmodaluserdata = false;
    public $personalWidth = Globals::W_3XL;
    public $idEdit = null;
    public $tipoData = null;

    public UserDataForm $form;
    //public ?User $modelItem = null;

    public $entornos = [];
    public $space = null;

    public $tipos = [];
    public $type = null;

    public $empresas = null;
    public $user = null;

    public function mount() //$openmodaluserdata, $idEdit = null): void
    {
        if ($this->idEdit) {
            $this->user = UserServices::getById($this->idEdit);
            $this->form->user_id = $this->idEdit;
            $this->form->tipoData = $this->tipoData;
            if ($this->tipoData === 'Externo') {
                $this->form->empresa_id = count($this->user->userEmpresa) ? $this->user->userEmpresa->first()->empresa_id : null;
                $ue = UserEmpresaServices::userEmpresa($this->idEdit, $this->form->empresa_id);
                $this->form->telefono =  $ue ?  $ue->telefono : null;
            } else {
                $this->form->empresa_id = EmpresaServices::getById(1) ? 1 : null;
                $ue = AgenteServices::userAgente($this->idEdit);
                $this->form->telefono =  $ue ?  $ue->telefono : null;
            }
        }
    }

    public function render()
    {
        $this->empresas = EmpresaServices::allEmpresas()->get();
        return view('livewire.modals.userdata-modal-component');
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
        $this->reset(['openmodaluserdata']);
    }

    public function cancel()
    {
        $this->reset(['openmodaluserdata']);
        // $this->dispatch(['cancelModal'])->to(UsersComponent::class);
    }
}

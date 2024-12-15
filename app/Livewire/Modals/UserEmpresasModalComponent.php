<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\UserEmpresaForm;
use App\Livewire\UserEmpresasComponent;
use App\Models\UserEmpresa;
use App\Services\EmpresaServices;
use App\Services\UserEmpresaServices;
use App\Services\UserServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class UserEmpresasModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public UserEmpresaForm $form;
    //public ?UserEmpresa $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = UserEmpresaServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setUserEmpresa($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $datanombreempresas = EmpresaServices::allEmpresas()->get();

        $datausuario = UserServices::allUsuarioNoEmpresas()->get();
        #
        return view('livewire.modals.user-empresas-modal-component', compact('datanombreempresas', 'datausuario'));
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
        $this->dispatch(['cancelModal'])->to(UserEmpresasComponent::class);
    }
}

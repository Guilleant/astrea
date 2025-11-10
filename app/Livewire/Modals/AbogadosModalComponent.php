<?php

namespace App\Livewire\Modals;

use App\Livewire\AbogadosComponent;
use App\Livewire\Forms\AbogadoForm;
use App\Models\Abogado;
use App\Models\Valor;
use App\Services\AbogadoServices;
use App\Services\DependenciasServices;
use App\Services\UserServices;
use App\Services\ValorServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class AbogadosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public AbogadoForm $form;
    //public ?Abogado $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = AbogadoServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setAbogado($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $dependencias = DependenciasServices::allselect();
        $users = UserServices::allselect(2);
        $tipos = ValorServices::allselectByTipo('%tipo%ident%');

        return view('livewire.modals.abogados-modal-component', compact('dependencias', 'users', 'tipos'));
    }

    public function save()
    {

        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $message = $resp->getData()->message;
            if (preg_match('/duplicate|unique/i', $message)) {
                $this->error("Error al Guardar", "Al parecer ya existe un registro con ese dato.", position: 'toast-bottom');
            } else {
                $this->error("Error al Guardar", $message, position: 'toast-bottom');
            }
        }

        $this->dispatch(['resetComponent']);
        $this->reset(['openmodalcreate']);
    }

    public function cancel()
    {
        $this->reset(['openmodalcreate']);
        $this->dispatch(['cancelModal'])->to(AbogadosComponent::class);
    }
}

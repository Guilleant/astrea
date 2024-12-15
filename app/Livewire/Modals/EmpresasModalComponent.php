<?php

namespace App\Livewire\Modals;

use App\Livewire\EmpresasComponent;
use App\Livewire\Forms\EmpresaForm;
use App\Models\Empresa;
use App\Services\EmpresaServices;
use App\Services\RegionDepartamentoMunicipioServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class EmpresasModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public EmpresaForm $form;
    //public ?Empresa $modelItem = null;

    public $banners;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = EmpresaServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setEmpresa($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $data = RegionDepartamentoMunicipioServices::allMunicipioDpto()
            ->get();

        return view('livewire.modals.empresas-modal-component', compact('data'));
    }

    public function save()
    {
        dd($this->banners);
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
        $this->dispatch(['cancelModal'])->to(EmpresasComponent::class);
    }
}

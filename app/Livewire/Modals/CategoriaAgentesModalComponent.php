<?php

namespace App\Livewire\Modals;

use App\Livewire\CategoriaAgentesComponent;
use App\Livewire\CategoriasComponent;
use App\Livewire\Forms\CategoriaAgenteForm;
use App\Models\CategoriaAgente;
use App\Services\AgenteServices;
use App\Services\CategoriaAgenteServices;
use App\Services\CategoriaServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class CategoriaAgentesModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_XL;

    public CategoriaAgenteForm $form;
    //public ?CategoriaAgente $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = CategoriaAgenteServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setCategoriaAgente($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $datacategoriaid = CategoriaServices::allcategoriaagente()->get();
        #dd($datacategoriaid);
        $dataagenteid = AgenteServices::allagenteid()->get();
        #dd($dataagenteid);
        return view('livewire.modals.categoriaagentes-modal-component', compact('datacategoriaid', 'dataagenteid'));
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
        $this->dispatch(['cancelModal'])->to(CategoriaAgentesComponent::class);
    }
}

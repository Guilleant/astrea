<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\ProcesoForm;
use App\Livewire\ProcesosComponent;
use App\Models\Proceso;
use App\Services\AbogadoServices;
use App\Services\DemandanteServices;
use App\Services\DependenciasServices;
use App\Services\EstadoServices;
use App\Services\ProcesoServices;
use App\Services\ValorServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class ProcesosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_SC2XL;

    public ProcesoForm $form;
    //public ?Proceso $modelItem = null;

    public $abogados = [];

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = ProcesoServices::getById($idEdit);
            if ($modelItem && $modelItem->exists) {
                $this->form->setProceso($modelItem);
            }
        } else {
            $this->form->estado_id = 1;
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        // if ($this->form->editId) {
        //     dd($this->form->fechaproceso);
        // }

        $dependencias = DependenciasServices::allselect();
        $clases = ValorServices::allselectByTipo('%clase%proceso%');
        $despachos = ValorServices::allselectByTipo('%despacho%');
        $this->actualizarAbogados();
        $tipos = ValorServices::allselectByTipo('%tipo%ident%');
        $estados = EstadoServices::allselect();
        return view('livewire.modals.procesos-modal-component', compact('dependencias', 'clases', 'despachos', 'tipos', 'estados'));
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
        $this->dispatch(['cancelModal'])->to(ProcesosComponent::class);
    }

    public function updated($property)
    {
        if ($property === 'form.numeroidentificacion') {
            $nroIdentificacion = $this->form->numeroidentificacion;

            // Solo actualiza solicitante_id, no modifica nroIdentificacion
            $demandante = DemandanteServices::getByNroIdentificacion($nroIdentificacion);

            $this->form->demandante_id = $demandante?->id;
            $this->form->tipodocumento_id = $demandante?->tipodocumento_id;
            $this->form->nombre = $demandante?->nombre;
            $this->form->telefono = $demandante?->telefono;
            $this->form->email = $demandante?->email;
        } elseif ($property === 'form.dependencia_id') {
            $this->actualizarAbogados();
        }
    }

    public function actualizarAbogados()
    {
        if ($this->form->dependencia_id) {
            $this->abogados = AbogadoServices::allselectByDependencia($this->form->dependencia_id);
        } else {
            $this->abogados = [];
        }
    }
}

<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\RedireccionForm;
use App\Livewire\ProcesosComponent;
use App\Models\Redireccion;
use App\Services\DependenciasServices;
use App\Services\ProcesoServices;
use App\Services\RedireccionServices;
use App\Utils\Globals;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Mary\Traits\Toast;


class RedireccionsModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_2XL;

    public $idEdit;
    public $proceso;

    public RedireccionForm $form;
    //public ?Redireccion $modelItem = null;

    public function mount($openmodalcreate): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($this->idEdit) {
            $this->proceso = ProcesoServices::getById($this->idEdit);
        }

        //Iniciar valores por defecto de los campos del form
    }

    public function render()
    {
        $user = Auth::user();
        $deps = ($user && $user->role === 'Abogado') ? $user->abogado->dependencia_id : (($user && $user->role === 'Dependencia') ? $user->dependencia->id : []);
        $dependencias = DependenciasServices::allselect($deps);
        return view('livewire.modals.redireccions-modal-component', compact('dependencias'));
    }

    public function save()
    {

        $this->form->proceso_id = $this->proceso->id;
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
}

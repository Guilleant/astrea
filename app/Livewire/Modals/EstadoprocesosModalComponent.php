<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\EstadoprocesoForm;
use App\Livewire\ProcesosComponent;
use App\Models\Estadoproceso;
use App\Services\EstadoprocesoServices;
use App\Services\EstadoServices;
use App\Services\ProcesoServices;
use App\Utils\Globals;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Mary\Traits\Toast;


class EstadoprocesosModalComponent extends Component
{
    use Toast, WithFileUploads;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_3XL;

    public $idEdit;
    public $proceso;

    public EstadoprocesoForm $form;
    public $newFile = [];

    public $idGalería;
    public $idFileInput;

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
        $this->idGalería = uniqid();
        $this->idFileInput = uniqid();

        $estados = EstadoServices::allselect();
        return view('livewire.modals.estadoprocesos-modal-component', compact('estados'));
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

    public function updatedNewFile()
    {
        // Fusionar los nuevos con los que ya estaban
        // Fusionar sin duplicados por nombre de archivo
        $existingNames = array_map(function ($file) {
            return is_object($file) ? $file->getClientOriginalName() : (is_array($file) && isset($file['name']) ? $file['name'] : $file);
        }, $this->form->file);

        foreach ($this->newFile as $file) {
            $name = is_object($file) ? $file->getClientOriginalName() : (is_array($file) && isset($file['name']) ? $file['name'] : $file);
            if (!in_array($name, $existingNames)) {
                $this->form->file[] = $file;
                $existingNames[] = $name;
            }
        }

        // Limpiar la variable temporal
        $this->newFile = [];
    }

    public function removeFile($id)
    {
        unset($this->form->file[$id]);
        $this->form->file = array_values($this->form->file);
    }
}

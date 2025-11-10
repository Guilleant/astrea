<?php

namespace App\Livewire;

use App\Livewire\Forms\ProcesoForm;
use App\Services\AbogadoServices;
use App\Services\DemandanteServices;
use App\Services\DependenciasServices;
use App\Services\EstadoServices;
use App\Services\ProcesoServices;
use App\Services\ValorServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class ProcesosCreateComponent extends Component
{
    use Toast, WithFileUploads;

    public ProcesoForm $form;
    public $abogados = [];
    public $newFile = [];

    public $idGalería;
    public $idFileInput;

    public function mount() {}

    public function render()
    {
        $this->idGalería = uniqid();
        $this->idFileInput = uniqid();

        $dependencias = DependenciasServices::allselect();
        $clases = ValorServices::allselectByTipo('%clase%proceso%');
        $despachos = ValorServices::allselectByTipo('%despacho%');
        $this->actualizarAbogados();
        $tipos = ValorServices::allselectByTipo('%tipo%ident%');
        return view('livewire.procesos-create-component', compact('dependencias', 'clases', 'despachos', 'tipos'));
    }

    public function save()
    {

        $this->form->estado_id = EstadoServices::first()?->id;
        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
            $this->dispatch(['resetComponent']);
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }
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

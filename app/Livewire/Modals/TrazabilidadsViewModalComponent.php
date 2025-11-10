<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\TrazabilidadForm;
use App\Livewire\ProcesosComponent;
use App\Livewire\TicketsComponent;
use App\Livewire\TrazabilidadsComponent;
use App\Models\Trazabilidad;
use App\Services\AgenteServices;
use App\Services\EstadoprocesoServices;
use App\Services\ProcesoServices;
use App\Services\TicketServices;
use App\Services\TrazabilidadServices;
use App\Utils\Globals;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Mary\Traits\Toast;


class TrazabilidadsViewModalComponent extends Component
{
    use Toast, WithFileUploads;

    public $openmodalvertrazabilidad = false;
    public $idEdit = null;
    public $personalWidth = Globals::W_3XL;

    //public ?Trazabilidad $modelItem = null;
    public $idGalería;
    public $idFileInput;

    public $viewEvid = false;
    public $trazabilidadId = null;

    public function mount(): void {}

    public function render()
    {
        $dataTicket = ($this->idEdit ? ProcesoServices::getById($this->idEdit) : null);
        $this->idGalería = uniqid();
        $this->idFileInput = uniqid();
        $trazabilidad = EstadoprocesoServices::getByProcesoId($this->idEdit);
        return view('livewire.modals.trazabilidads-view-modal-component', compact('dataTicket', 'trazabilidad'));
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
        $this->reset(['openmodalvertrazabilidad']);
    }

    public function cancel()
    {
        $this->reset(['openmodalvertrazabilidad']);
        $this->dispatch(['cancelModal'])->to(ProcesosComponent::class);
    }

    public function removeFile($id)
    {
        unset($this->form->file[$id]);
    }

    public function viewEvidencias($id)
    {
        $this->viewEvid = true;
        $this->trazabilidadId = $id;
    }
}

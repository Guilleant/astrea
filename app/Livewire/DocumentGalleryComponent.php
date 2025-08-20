<?php

namespace App\Livewire;

use App\Services\EvidenciaTicketServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class DocumentGalleryComponent extends Component
{
    use Toast;

    public $evidencias = [];
    public $idEdit;
    public $modelo;
    public $campo =  null;

    //Para abrir los modales
    public $openmodaldeleteevidencia = false;
    public $idDeleteEvidencia = null;

    public function mount() {}

    public function render()
    {
        $this->loadEvidencias();
        return view('livewire.document-gallery-component');
    }

    // Delete action
    public function delete($id): void
    {
        $this->idDeleteEvidencia = $id;
        $this->openmodaldeleteevidencia = true;
    }

    public function cancelDelete(): void
    {
        $this->idDeleteEvidencia = null;
        $this->openmodaldeleteevidencia = false;
    }

    public function confirmDelete(): void
    {
        $serviceClass = "\\App\\Services\\" . $this->modelo . "Services";
        if (!$this->campo) {
            $resp = $serviceClass::delete($this->idDeleteEvidencia);
        } else {
            $registro = $serviceClass::getById($this->idEdit);
            $field = $this->campo;
            if ($registro) {
                $registro->$field = '';
                $registro->save();
            }
            $resp = response()->json(['message' => 'OK'], 200);
        }

        if ($resp->getStatusCode() == 200) {
            $this->loadEvidencias();
            $this->warning("Eliminado", position: 'toast-bottom');
        } else {
            $this->error("Error al Eliminar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->cancelDelete();
    }

    public function loadEvidencias()
    {
        $serviceClass = "\\App\\Services\\" . $this->modelo . "Services";

        $this->evidencias = $serviceClass::all($this->idEdit);
    }
}

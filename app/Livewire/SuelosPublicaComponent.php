<?php

namespace App\Livewire;

use App\Livewire\Forms\SueloForm;
use App\Models\Documento;
use App\Models\Documentotiposolicitud;
use App\Services\DocumentotiposolicitudServices;
use App\Services\EstablecimientoeventoServices;
use App\Services\PredioServices;
use App\Services\SolicitanteServices;
use App\Services\TipoidentificacionServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class SuelosPublicaComponent extends Component
{
    use Toast, WithFileUploads;

    public SueloForm $form;
    public $step = 1;
    public $steps = [1, 2, 3, 4];
    public $establecimientos = [];
    public $predios = [];
    public $publica = true;

    public $openmodalcreate = false;
    public $idEdit = null;
    public $idmodalcreate;

    public $idGalería;
    public $idFileInput;

    public $newFile = [];

    protected $listeners = ['clienteCreado' => 'actualizar'];

    public function openModalCreateEst($id = null)
    {
        $this->idEdit = $id;
        $this->openmodalcreate = true;
        $this->idmodalcreate = uniqid();
    }

    public function mount() {}

    #[Layout('components.layouts.publica')]
    public function render()
    {
        $tipos = [['id' => 'Nuevo', 'name' => 'Nuevo'], ['id' => 'Renovación', 'name' => 'Renovación']];
        $tiposidentificacion = TipoidentificacionServices::allselect();

        $this->idGalería = uniqid();
        $this->idFileInput = uniqid();

        //Solamente para uso de suelos
        $textoDocumentos = DocumentotiposolicitudServices::getTextoDocumentos(1);

        $this->actualizar();

        if ($this->form->referenciaCatastral) {
            $this->actualizarPredio();
        } else {
            $this->predios = [];
        }

        return view('livewire.suelos-publica-component', compact('tipos', 'tiposidentificacion', 'textoDocumentos'));
    }

    public function save()
    {
        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado.\n" . $resp->getData()->message, position: 'toast-bottom');
            $this->form->reset();
            $this->step = 1;
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }
    }

    public function actualizar()
    {
        $this->establecimientos = EstablecimientoeventoServices::allselect();
    }

    public function actualizarPredio()
    {
        $referencia = $this->form->referenciaCatastral = trim($this->form->referenciaCatastral);

        $this->predios = [];
        // $this->form->predio_id = null;

        if (trim($referencia) === '') {
            return;
        }

        $this->predios = PredioServices::getByReferenciaCatastral($referencia);

        $ids = array_column($this->predios, 'id');

        if (!in_array($this->form->predio_id, $ids)) {
            $this->form->predio_id = null;
        }
    }

    public function recargaReferenciaCatastral()
    {
        $this->form->referenciaCatastral = '';
        $this->actualizarPredio();
    }

    public function updated($property)
    {
        if ($property === 'form.establecimientoEvento_id') {
            $establecimientoId = $this->form->establecimientoEvento_id;

            // Solo actualiza razonSocial_Evento, no modifica establecimientoEvento_id
            $establecimiento = EstablecimientoeventoServices::getById($establecimientoId);

            $this->form->razonSocial_Evento = null;
            $this->form->tipoidentificacion_id = null;
            $this->form->identificacionRepresentante = null;
            $this->form->nombreRepresentante = null;
            $this->form->direccionEstablecimiento_Evento = null;

            if ($establecimiento) {
                $this->form->razonSocial_Evento = $establecimiento->razonSocial_Evento;
                $this->form->tipoidentificacion_id = $establecimiento->tipoidentificacion_id;
                $this->form->identificacionRepresentante = $establecimiento->identificacionRepresentante;
                $this->form->nombreRepresentante = $establecimiento->nombreRepresentante;
                $this->form->direccionEstablecimiento_Evento = $establecimiento->direccionEstablecimiento_Evento;
            }

            $this->actualizar();
            $this->form->establecimientoEvento_id = $establecimientoId;
        } elseif ($property === 'form.nroIdentificacion') {
            $nroIdentificacion = $this->form->nroIdentificacion;

            // Solo actualiza solicitante_id, no modifica nroIdentificacion
            $solicitante = SolicitanteServices::getByNroIdentificacion($nroIdentificacion);

            $this->form->solicitante_id = null;
            $this->form->tipoidentificacion_id2 = null;
            $this->form->nombreSolicitante = null;
            $this->form->ultimaDireccionSolicitante = null;

            if ($solicitante) {
                $this->form->solicitante_id = $solicitante->id;
                $this->form->tipoidentificacion_id2 = $solicitante->tipoidentificacion_id;
                $this->form->nombreSolicitante = $solicitante->nombreSolicitante;
                $this->form->ultimaDireccionSolicitante = $solicitante->ultimaDireccionSolicitante;
            }
        } elseif ($property === 'form.referenciaCatastral') {
            $this->actualizarPredio();
        }
    }

    public function next()
    {
        if ($this->step < 4) {
            $this->step++;
        }

        if ($this->step == 2) {
            $this->actualizar();
        } elseif ($this->step == 4) {
            $this->actualizarPredio($this->form->referenciaCatastral);
        }
    }

    public function prev()
    {
        if ($this->step > 1) {
            $this->step--;
        }

        if ($this->step == 2) {
            $this->actualizar();
        }
    }

    public function removeFile($id)
    {
        unset($this->form->file[$id]);
        $this->form->file = array_values($this->form->file);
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

    public function cancel()
    {
        $this->form->reset();
        $this->step = 1;
    }

    public function setStep($step)
    {
        if (in_array($step, $this->steps)) {
            $this->step = $step;
        } else {
            $this->error("Error", "Paso no válido", position: 'toast-bottom');
        }
    }
}

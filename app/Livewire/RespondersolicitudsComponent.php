<?php

namespace App\Livewire;

use App\Livewire\Forms\RespuestasolicitudForm;
use App\Services\ActividadpotServices;
use App\Services\AreaServices;
use App\Services\CuadrousoServices;
use App\Services\FirmaautorizadaServices;
use App\Services\RespuestasolicitudServices;
use App\Services\SueloServices;
use App\Utils\Globals;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class RespondersolicitudsComponent extends Component
{
    use Toast;

    public $personalWidth = Globals::W_7XL;

    public $idsuelo = 0;
    public $modalPreview = false;
    public $rutadoc = null;
    public $metadata = [
        'url'    => null,
        'path'   => null,
        'size'   => null,
        'mime'   => null,
        'lastModified' => null,
    ];

    public $areas = [];
    public $actividades = [];
    public $cuadros = [];
    public $secres = [];
    public $proyec = [];
    public $aprobo = [];
    public $estados = [];

    public RespuestasolicitudForm $form;

    public $guardar;
    public $guardary;
    public $guardarz;
    public $habilitarRespuesta;

    public function mount()
    {
        // asignar valores iniciales del form si aplica
        $this->areas = AreaServices::allselect()->toArray();
        $this->actividades = ActividadpotServices::allselect()->toArray();
        $this->secres = FirmaautorizadaServices::allselect('Secre')->toArray();
        $this->proyec = FirmaautorizadaServices::allselect('Proyec')->toArray();
        $this->aprobo = FirmaautorizadaServices::allselect('Aprob')->toArray();

        $this->form->establecimientoSN = false;

        //Verificar si tiene respuesta la solicitud
        $modelItem = RespuestasolicitudServices::getBySueloId($this->idsuelo);

        if ($modelItem) {
            $this->form->setRespuestasolicitud($modelItem);
        }

        RespuestasolicitudServices::getEstadosPlaneacion($this->estados, $this->guardar, $this->guardary, $this->guardarz);

        $this->form->estado = $this->estados[0]['id'] ?? null;
    }

    public function render()
    {
        $this->form->suelo_id = $this->idsuelo;
        $suelo = SueloServices::getById($this->idsuelo);

        $this->cuadros = CuadrousoServices::allselectByArea($this->form->area_id)->toArray();

        return view('livewire.respondersolicituds-component', compact('suelo'));
    }

    public function openmodalPreview($doc)
    {
        $this->metadata = $this->getFileMetadata($doc);
        $this->rutadoc = $this->metadata ? $this->metadata['url'] : null;
        $this->modalPreview = true;
    }

    public function getFileMetadata($doc)
    {
        // Asegurar que $doc sea la ruta relativa dentro del disco public
        // Ejemplo: 'uploads/documento.pdf' y NO '/storage/uploads/documento.pdf'

        if (!Storage::disk('public')->exists($doc)) {
            return null;
        }

        return [
            'size'      => Storage::disk('public')->size($doc),         // Tamaño en bytes
            'mime'      => Storage::disk('public')->mimeType($doc),     // Tipo MIME
            'url'       => Storage::url($doc),                          // URL pública (/storage/...)
            'path'      => Storage::path($doc),         // Ruta física en el servidor
            'lastModified' => Storage::disk('public')->lastModified($doc), // timestamp última modificación
        ];
    }

    public function save()
    {
        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
            return redirect()->route('suelos');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }
    }

    public function updated($property)
    {
        if ($property === 'form.area_id') {
            $this->actualizaCuadroUsos();
        }
    }

    public function actualizaCuadroUsos()
    {
        $this->cuadros = [];
        if ($this->form->area_id) {
            $this->cuadros = CuadrousoServices::allselectByArea($this->form->area_id)->toArray();
        }
    }

    public function puedeResponder($idsuelo = 0)
    {
        return SueloServices::puedeResponder($idsuelo);
    }
}

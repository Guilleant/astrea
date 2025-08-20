<?php

namespace App\Livewire;

use App\Services\ActividadpotServices;
use App\Services\AreaServices;
use App\Services\CuadrousoServices;
use App\Services\RespuestasolicitudServices;
use App\Services\SueloServices;
use App\Utils\Globals;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class RespondersolicitudsComponent extends Component
{
    use Toast;

    public $personalWidth = Globals::W_7XL;

    public $idsuelo = null;
    public $modalPreview = false;
    public $rutadoc = null;
    public $metadata = [
        'url'    => null,
        'path'   => null,
        'size'   => null,
        'mime'   => null,
        'lastModified' => null,
    ];

    public function mount() {}

    public function render()
    {
        $suelo = SueloServices::getById($this->idsuelo);
        $areas = AreaServices::allselect()->toArray();
        $actividades = ActividadpotServices::allselect()->toArray();
        $cuadros = CuadrousoServices::allselect()->toArray();

        return view('livewire.respondersolicituds-component', compact('suelo', 'areas', 'actividades', 'cuadros'));
    }

    public function openmodalPreview($doc)
    {
        $this->metadata = $this->getFileMetadata($doc);
        $this->rutadoc = $this->metadata['url'];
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
}

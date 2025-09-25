<?php

namespace App\Livewire;

use App\Services\CertificadoDompdfServices;
use App\Services\RespuestasolicitudServices;
use App\Services\SolicitudreciboServices;
use App\Services\SueloServices;
use Carbon\Carbon;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class SolicitudrecibosComponent extends Component
{
    use WithPagination;
    use Toast;

    public string $search = '';
    public $numItems = 5;
    public $items = [
        [
            'id' => 5,
            'name' => '5'
        ],
        [
            'id' => 10,
            'name' => '10'
        ],
        [
            'id' => 50,
            'name' => '50'
        ],
        [
            'id' => 100,
            'name' => '100'
        ],
    ];

    public bool $drawer = false;

    public array $sortBy = ['column' => 'solicitante_id', 'direction' => 'asc'];

    public $headers;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    protected $listeners = ['resetComponent', 'cancelModal'];

    //Para controlar el modal de creación y edición
    public $openmodalcreatesuelo = false;
    public $idEditsuelo = null;
    public $idmodalcreate;

    public function openModalCreate($id = null)
    {
        $this->idEditsuelo = $id;
        $this->openmodalcreatesuelo = true;
        $this->idmodalcreate = uniqid();
    }
    //Fin Para controlar el modal de creación y edición

    public function mount()
    {
        $this->headers = $this->headers();
        $this->numItems = $this->items[0]['id'];
    }

    public function render()
    {
        $rows = $this->rows();
        return view('livewire.solicitudrecibos-component', compact('rows'));
    }

    // Clear filters
    public function clear(): void
    {
        $this->reset(['search', 'drawer']);
        $this->success('Filtros limpiados.', position: 'toast-bottom');
    }

    // Delete action
    public function delete($id): void
    {
        $this->idDelete = $id;
        $this->openmodaldelete = true;
    }

    public function cancelDelete(): void
    {
        $this->idDelete = null;
        $this->openmodaldelete = false;
    }

    public function confirmDelete(): void
    {
        $resp = SueloServices::delete($this->idDelete);

        if ($resp->getStatusCode() == 200) {
            $this->warning("Eliminado", position: 'toast-bottom');
        } else {
            $this->error("Error al Eliminar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->cancelDelete();
    }

    // Table headers
    public function headers(): array
    {
        return [
            ['key' => 'solicitante.nombreSolicitante', 'label' => 'Solicitante', 'class' => 'w-20'],
            ['key' => 'telefonoNotificacion', 'label' => 'Teléfono', 'class' => 'w-20'],
            ['key' => 'correoNotificacion', 'label' => 'Correo', 'class' => 'w-40'],
            ['key' => 'observaciones', 'label' => 'Observaciones', 'class' => 'w-40'],
            ['key' => 'respuesta', 'label' => 'Estado', 'class' => 'w-20']
        ];
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        return  SolicitudreciboServices::paginate($this->search, $this->sortBy, $this->numItems);
    }

    public function updatedSortBy()
    {
        $this->sortBy['direction'] == 'desc' ? 'asc' : 'desc';
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedNumItems()
    {
        $this->resetPage();
    }

    public function resetComponent()
    {
        $this->openmodalcreatesuelo = false;
        $this->render();
    }

    public function cancelModal()
    {
        $this->idEditsuelo = null;
    }

    public function puedeResponder($idsuelo)
    {
        return SolicitudreciboServices::puedeResponder($idsuelo);
    }

    public function isAprobado($idsuelo = 0)
    {
        return SolicitudreciboServices::isAprobado($idsuelo);
    }
    public function descargarRecibo($idrecibo = 0)
    {
        $ruta = SolicitudreciboServices::getRutaRecibo($idrecibo);
        $this->descargarArchivo($ruta);
    }

    public function descargarArchivo($ruta = '')
    {
        try {
            if ($ruta && Storage::disk('public')->exists($ruta)) {
                // URL pública para abrir en navegador
                $url = asset("storage/{$ruta}");

                // si se llama desde Livewire
                $this->dispatch('open-pdf', url: $url);
            } else {
                $this->error("Error al Descargar", "El archivo no existe.", position: 'toast-bottom');
            }
        } catch (Exception $e) {
            $this->error("Error al Descargar", $e->getMessage(), position: 'toast-bottom');
        }
    }
}

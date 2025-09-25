<?php

namespace App\Livewire;

use App\Services\RespuestarecibosueloServices;
use App\Services\RespuestasolicitudServices;
use App\Services\SolicitudreciboServices;
use App\Utils\Globals;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class ConsultarsolicitudComponent extends Component
{
    use WithPagination;
    use Toast;

    public string $search = '';
    public $numItems;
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

    public $consultar = [
        ['id' => 1, 'name' => 'Recibos'],
        ['id' => 2, 'name' => 'Uso de suelos'],
    ];

    public $itemconsulta;

    public bool $drawer = false;

    public array $sortBy = ['column' => 'suelos.created_at', 'direction' => 'asc'];

    public $headers;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    protected $listeners = ['resetComponent', 'cancelModal'];

    //Para controlar el modal de creación y edición
    public $openmodalcreate = false;
    public $idEdit = null;
    public $idmodalcreate;

    public $nroident;

    public function openModalCreate($id = null)
    {
        $this->idEdit = $id;
        $this->openmodalcreate = true;
        $this->idmodalcreate = uniqid();
    }
    //Fin Para controlar el modal de creación y edición

    public function mount()
    {
        $this->headers = $this->headers();
        $this->numItems = $this->items[0]['id'];
        $this->itemconsulta = $this->consultar[0]['id'];
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        $this->headers = $this->headers();
        $rows = $this->rows();
        return view('livewire.consultarsolicitud-component', compact('rows'));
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

    public function headers(): array
    {
        if ($this->itemconsulta == 2) {
            return [
                ['key' => 'establecimientoEvento.razonSocial_Evento', 'label' => 'Establecimiento/Evento', 'class' => 'w-64'],
                ['key' => 'created_at', 'label' => 'Fecha', 'class' => 'w-20'],
                ['key' => 'respuesta.estado', 'label' => 'Estado', 'class' => 'w-20']
            ];
        }

        return [
            ['key' => 'solicitante.nombreSolicitante', 'label' => 'Solicitante', 'class' => 'w-64'],
            ['key' => 'created_at', 'label' => 'Fecha', 'class' => 'w-20'],
            ['key' => 'respuesta.estado', 'label' => 'Estado', 'class' => 'w-20']
        ];
    }


    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        if ($this->itemconsulta == 2) {
            return  RespuestasolicitudServices::paginateconsulta($this->search, $this->nroident, $this->sortBy, $this->numItems);
        }
        return  RespuestarecibosueloServices::paginateconsulta($this->search, $this->nroident, $this->sortBy, $this->numItems);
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

    public function updatedNroident()
    {
        $this->resetPage();
    }


    public function generarCertificadoSuelo($idsuelo)
    {
        $response = Globals::generarPdfSuelo($idsuelo);

        if ($response->getStatusCode() == 200) {
            $relativePath = $response->getData()->relativePath;

            // URL pública para abrir en navegador
            $url = asset("storage/{$relativePath}");

            // si se llama desde Livewire
            $this->dispatch('open-pdf', url: $url);

            // Retornar el path completo en el servidor
            $path = storage_path("app/public/{$relativePath}");

            // En este punto ya tienes el archivo PDF en storage/app/public/
            // Luego aquí lo podrías adjuntar y enviar por correo
            // Ejemplo: Mail::to(...)->send(new CertificadoMail($path));

            $this->success("Certificado generado", position: 'toast-bottom');
        } else {
            $this->warning($response->getData()->message, position: 'toast-bottom');
        }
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

    public function puedeDescargar()
    {
        return $this->itemconsulta == 1;
    }

    public function puedeGenerar()
    {
        return $this->itemconsulta == 2;
    }
}

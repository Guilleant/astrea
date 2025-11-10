<?php

namespace App\Livewire;

use App\Services\ProcesoServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class ProcesosComponent extends Component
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

    public array $sortBy = ['column' => 'numeroproceso', 'direction' => 'asc'];

    public $headers;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    protected $listeners = ['resetComponent', 'cancelModal'];

    //Para controlar el modal de creación y edición
    public $openmodalcreate = false;
    public $idEdit = null;
    public $idmodalcreate;

    public $openmodalredireccion = false;
    public $idmodalredireccion;

    public $openmodalestadoproceso = false;
    public $idmodalestadoproceso;

    public $openmodalvertrazabilidad = false;
    public $idmodalvertrazabilidad;

    public function openModalCreate($id = null)
    {
        $this->idEdit = $id;
        $this->openmodalcreate = true;
        $this->idmodalcreate = uniqid();
    }

    public function openModalRedirection($id = null)
    {
        $this->idEdit = $id;
        $this->openmodalredireccion = true;
        $this->idmodalredireccion = uniqid();
    }

    public function openModalEstadoProceso($id = null)
    {
        $this->idEdit = $id;
        $this->openmodalestadoproceso = true;
        $this->idmodalestadoproceso = uniqid();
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
        return view('livewire.procesos-component', compact('rows'));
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
        $resp = ProcesoServices::delete($this->idDelete);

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
            ['key' => 'numeroproceso', 'label' => 'Proceso No.', 'class' => 'w-12'],
            ['key' => 'fechaproceso', 'label' => 'Fecha', 'class' => 'w-12'],
            ['key' => 'dependencia.user.name', 'label' => 'Dependencia', 'class' => 'w-20'],
            ['key' => 'despacho.valor', 'label' => 'Despacho.', 'class' => 'w-32'],
            ['key' => 'demandante.nombre', 'label' => 'Demandante.', 'class' => 'w-32'],
            ['key' => 'link', 'label' => 'Enlace', 'class' => 'w-12'],
            ['key' => 'estado.nombre', 'label' => 'Estado', 'class' => 'w-16'],
        ];
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        return  ProcesoServices::paginate($this->search, $this->sortBy, $this->numItems);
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
        $this->openmodalcreate = false;
        $this->render();
    }

    public function cancelModal()
    {
        $this->idEdit = null;
    }

    public function verTrazabilidad($id)
    {
        $this->idEdit = $id;
        $this->idmodalvertrazabilidad = uniqid();
        $this->openmodalvertrazabilidad = true;
    }
}

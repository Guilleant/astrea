<?php

namespace App\Livewire;

use App\Services\ContratoServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class ContratosComponent extends Component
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

    public array $sortBy = ['column' => 'nombrecontrato', 'direction' => 'asc'];

    public $headers;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    protected $listeners = ['resetComponent', 'cancelModal'];

    //Para controlar el modal de creación y edición
    public $openmodalcreate = false;
    public $idEdit = null;
    public $idmodalcreate;
    public $contrato = null;

    public $openmodaldocumentocontrato = false;
    public $idmodaldocumentocontrato;

    public function openModalCreate()
    {

        $this->dispatch('modalcreate');
        $this->openmodalcreate = true;
        $this->idmodalcreate = rand();
    }

    public function edit($id)
    {
        $this->idEdit = $id;
        $this->contrato = ContratoServices::getById($id);
        $this->openModalCreate();
    }
    //Fin Para controlar el modal de creación y edición

    public function openModalDocumentoContrato($id)
    {
        $this->openmodaldocumentocontrato = true;
        $this->idEdit = $id;
        $this->idmodaldocumentocontrato = uniqid();
    }

    public function mount()
    {
        $this->headers = $this->headers();
        $this->numItems = $this->items[0]['id'];
    }

    public function render()
    {
        $rows = $this->rows();
        return view('livewire.contratos-component', compact('rows'));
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
        $this->reset();
    }

    public function confirmDelete(): void
    {
        $resp = ContratoServices::delete($this->idDelete);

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
            ['key' => 'nombrecontrato', 'label' => 'Nombre', 'class' => 'w-64'],
            ['key' => 'descripcion', 'label' => 'Descripcion', 'class' => 'w-64'],
            /*  ['key' => 'habitacion', 'label' => 'Habitación', 'class' => 'w-20'],
            ['key' => 'cliente', 'label' => 'Cliente', 'sortable' => false] */
        ];
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        return  ContratoServices::paginate($this->search, $this->sortBy, $this->numItems);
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
}

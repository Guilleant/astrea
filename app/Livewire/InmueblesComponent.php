<?php

namespace App\Livewire;

use App\Models\Caracteristica;
use App\Models\Inmueble;
use App\Services\InmuebleServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;
use Livewire\Attributes\Layout;
use App\Utils\Globals;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use Livewire\WithFileUploads;
use Mary\Traits\WithMediaSync;

class InmueblesComponent extends Component
{
    use WithFileUploads, WithMediaSync;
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

    public $idVer = null;

    public bool $drawer = false;

    public array $sortBy = ['column' => 'descripcion', 'direction' => 'asc'];

    public $headers;


    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    protected $listeners = ['resetComponent'];

    //Para controlar el modal de creación y edición
    public $openmodalcreate = false;
    public $openmodaladdhabitacion = false;
    public $idmodalcreate;

    public $personalWidth = Globals::W_7XL;

    public $openmodalVer = false;
    public $idmodalVer;

    public $openmodalContrato = false;
    public $idmodalContrato;

    public $idEdit = null;
    public $inmueble = null;

    public $documentocontrato;
    public $caracteristicas = [];
    public $caracteristicasHabitacion = [];

    public $data;
    public $descripcionHabitacion;
   
    public $documentos = [];

    public $step = 1;




    public function openModalCreate()
    {
        $this->openmodalcreate = true;
        $this->idmodalcreate = rand();
    }
   
    public function openModalContrato()
    {
        $this->openmodalContrato = true;
        $this->idmodalContrato = rand();
    }
    public function openModalVer($id)
    {
        $this->idEdit = $id;
        $this->inmueble = Inmueble::find($id);
        $this->openmodalVer = true;
        $this->idmodalVer = rand();
    }

    public function edit($id)
    {
        $this->idEdit = $id;
        $this->openModalCreate();
    }

 
    public function cancel()
    {
        $this->reset(['openmodalcreate', 'openmodalVer', 'openmodalContrato', 'openmodaladdhabitacion']);
    }
    //Fin Para controlar el modal de creación y edición

    public function mount()
    {
        $this->headers = $this->headers();
        $this->numItems = $this->items[0]['id'];
    }

    public function layout()
    {
        if (Auth::user()) {
            return Auth::user()->propietarioArrendatario->grupo->tipo == 'pautar' ? 'components.layouts.publica' : 'components.layouts.app';
        }
        return 'components.layouts.publica';
    }

    public function render()
    {
        $rows = $this->rows();
        return view('livewire.componentes.public.inmuebles-component', compact('rows'));
        # return view('livewire.componentes.public.inmuebles-component', compact('rows'))->layout($this->layout());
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
        $resp = InmuebleServices::delete($this->idDelete);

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
            ['key' => 'descripcion', 'label' => 'Nombre', 'class' => 'w-64'],
            ['key' => 'direccion', 'label' => 'Dirección', 'class' => 'w-20'],
            ['key' => 'estado', 'label' => 'Estado', 'class' => 'w-20'],
        ];
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        return  InmuebleServices::paginate($this->search, $this->sortBy, $this->numItems);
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

    

    public function next()
    {
        $this->step++;
    }

    public function prev()
    {
        $this->step--;
    }
}

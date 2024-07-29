<?php

namespace App\Livewire;

use App\Livewire\Forms\PropietarioarrendatarioForm;
use App\Models\Propietarioarrendatario;
use App\Services\GrupoServices;
use App\Services\PropietarioarrendatarioServices;
use App\Services\TipoidentificacionServices;
use App\Services\UserServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class PropietarioarrendatariosComponent extends Component
{
    use WithPagination;
    use Toast;

    public PropietarioarrendatarioForm $editForm;
    public ?Propietarioarrendatario $modelItem = null;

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

    public array $sortBy = ['column' => 'razonsocial', 'direction' => 'asc'];

    public $headers;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    protected $listeners = ['resetComponent'];

    //Para controlar el modal de creación y edición
    public $openmodalcreate = false;
    public $idEdit = null;
    public $idmodalcreate;

    public $tipoIdentificacions;
    public $groups;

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
        $this->loadEditForm();
    }

    public function render()
    {
        $this->loadEditForm();
        $rows = $this->rows();
        return view('livewire.propietarioarrendatarios-component', compact('rows'));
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
        $resp = PropietarioarrendatarioServices::delete($this->idDelete);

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
            ['key' => 'id', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'tipo', 'label' => 'Tipo', 'class' => 'w-20'],
            ['key' => 'razonsocial', 'label' => 'Razon social', 'class' => 'w-64'],
            ['key' => 'email', 'label' => 'E-mail', 'sortable' => false]
        ];
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        return  PropietarioarrendatarioServices::paginate($this->search, $this->sortBy, $this->numItems);
    }

    // TODO: Edit action
    public function editPropietarioarrendatario()
    {
        $resp = $this->editForm->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Editado correctamente", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }
    }

    public function loadEditForm()
    {
        if (Auth::user()->roles[0]->name != 'Administrador') {
            $this->tipoIdentificacions = $this->tipoIdentificaciones();
            $this->groups = $this->grupos();

            $id = Auth::user()->id;
            $this->modelItem = PropietarioarrendatarioServices::getById($id);

            if ($this->modelItem && $this->modelItem->exists) {
                $this->editForm->setPropietarioarrendatario($this->modelItem);
            }
        }
    }

    public function tipoIdentificaciones()
    {
        $data = TipoidentificacionServices::all();
        return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['nombre']
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione tipo de identificación'
            ])
            ->toArray();
    }

    public function grupos()
    {
        $data = GrupoServices::all();
        return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['nombre']
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione grupo'
            ])
            ->toArray();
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
}

<?php

namespace App\Livewire;

use App\Livewire\Modals\UsersModalComponent;
use App\Services\AgenteServices;
use App\Services\UserEmpresaServices;
use App\Services\UserServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class UsersComponent extends Component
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

    public array $sortBy = ['column' => 'name', 'direction' => 'asc'];

    public $headers;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $openmodaluserroles = false;
    public $idDelete = null;
    public $openmodaluserdata = false;

    protected $listeners = ['resetComponent'];

    //Para controlar el modal de creación y edición
    public $openmodalcreate = false;
    public $idEdit = null;
    public $idmodalcreate;
    public $idmodaluserroles;
    public $idmodaluserdata;

    public $tipoData;

    public $tipoDelete;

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
    }

    public function render()
    {
        $rows = $this->rows();
        return view('livewire.users-component', compact('rows'));
    }

    // Clear filters
    public function clear(): void
    {
        $this->reset(['search', 'drawer']);
        $this->success('Filtros limpiados.', position: 'toast-bottom');
    }

    // Delete action
    public function delete($id, $tipo): void
    {
        $this->idDelete = $id;
        $this->openmodaldelete = true;
        $this->tipoDelete = $tipo;
    }

    public function cancelDelete(): void
    {
        $this->idDelete = null;
        $this->openmodaldelete = false;
    }

    public function confirmDelete(): void
    {
        if ($this->tipoDelete == 0) {
            $resp = UserServices::delete($this->idDelete);
        } elseif ($this->tipoDelete == 1) {
            $resp = AgenteServices::delete($this->idDelete);
        } else {
            $resp = UserEmpresaServices::delete($this->idDelete);
        }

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
            ['key' => 'name', 'label' => 'Name', 'class' => 'w-64'],
            ['key' => 'email', 'label' => 'E-mail', 'sortable' => false],
            ['key' => 'space', 'label' => 'Entorno', 'class' => 'w-64'],
            ['key' => 'agente', 'label' => '', 'class' => 'w-64'],
        ];
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        return  UserServices::paginate($this->search, $this->sortBy, $this->numItems);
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

    // public function cancelModal()
    // {
    //     $this->idEdit = null;
    // }

    public function userRoles($id)
    {
        $this->idEdit = $id;
        $this->openModalUserRoles();
    }

    public function openModalUserRoles()
    {
        $this->openmodaluserroles = true;
        $this->idmodaluserroles = uniqid();
    }

    public function userData($id, $tipoData)
    {
        $this->idEdit = $id;
        $this->tipoData = $tipoData;
        $this->openModalUserData();
    }

    public function openModalUserData()
    {
        $this->openmodaluserdata = true;
        $this->idmodaluserdata = uniqid();
    }
}

<?php

namespace App\Livewire\Componentes\Publica;

use App\Services\PlanServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class PlanesComponent extends Component
{
    use WithPagination;
    use Toast;


    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    //Para controlar el modal de creación y edición
    public $openmodalcreate = false;
    public $idEdit = null;
    public $idmodalcreate;

    public function openModalCreate($id = null)
    {
        $this->idEdit = $id;
        $this->openmodalcreate = true;
        $this->idmodalcreate = uniqid();
    }
    //Fin Para controlar el modal de creación y edición

    public function mount()
    {
    }

    public function render()
    {
        $planes = PlanServices::all();
        return view('livewire.componentes.publica.planes-component', compact('planes'))->layout('components.layouts.publica');
    }
}

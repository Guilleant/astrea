<?php

namespace App\Livewire\Componentes\Publica;

use App\Livewire\Forms\ResenaForm;
use App\Services\HabitacionesServices;
use App\Services\ResenaServices;
use App\Utils\Globals;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class MisHabitacionesComponent extends Component
{
    use WithPagination;
    use Toast;

    public string $searchResena = '';
    public string $search = '';
    public $numItemsHabitaciones = 5;
    public $numItemsResenas = 5;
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

    public array $sortBy = ['column' => 'descripcion', 'direction' => 'asc'];

    public $headers;

    public $habitacionSeleccionada;
    public ResenaForm $form;

    protected $listeners = ['resetComponent', 'cancelModal'];

    public $personalWidth = Globals::W_3XL;

    public $openmodaldelete = false;
    public $idDelete = null;
    public $modalHabitacion;
    public $modalResena;

    public $habitacionOptions = [];
    public $propietarioarrendatarioOptions = [];

    public function openModalHabitacion($id)
    {
        $this->modalHabitacion = true;
        $this->habitacionSeleccionada = HabitacionesServices::getById($id);
    }

    public function openModalResena($id, $isEditing = false)
    {
        $this->form->reset();
        $this->modalResena = true;
        $this->habitacionSeleccionada = HabitacionesServices::getById($id);

        if ($isEditing) {
            $resena = ResenaServices::all()->where('id', $id)->first();
        } else {
            $resena = ResenaServices::all()->where('habitacion_id', $id)->first();
        }

        if ($resena) {
            $resena->propietarioarrendatario_id = auth()->user()->id;
            $this->form->setResena($resena);
        }

        $this->propietarioarrendatarioOptions = array([
            'id' => auth()->user()->id,
            'name' => auth()->user()->name,
        ]);

        $this->habitacionOptions = array([
            'id' => $this->habitacionSeleccionada->id,
            'name' => $this->habitacionSeleccionada->descripcion,
        ]);

        $this->form->habitacion_id = $this->habitacionSeleccionada->id;
        $this->form->propietarioarrendatario_id = auth()->user()->id;
    }

    public function confirmarResena()
    {
        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->dispatch(['resetComponent']);
        $this->reset(['modalResena']);
    }

    public function cancelResena()
    {
        $this->modalResena = false;
    }

    public function mount()
    {
        $this->numItemsHabitaciones = $this->items[0]['id'];
        $this->numItemsResenas = $this->items[0]['id'];
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        $resenas = $this->resenas();
        $habitaciones = $this->habitaciones();
        return view('livewire.componentes.publica.mis-habitaciones-component', compact('habitaciones', 'resenas'));
    }

    // Clear filters
    public function clear(): void
    {
        $this->reset(['search']);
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
        $resp = ResenaServices::delete($this->idDelete);

        if ($resp->getStatusCode() == 200) {
            $this->warning("Eliminado", position: 'toast-bottom');
        } else {
            $this->error("Error al Eliminar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->cancelDelete();
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function habitaciones(): LengthAwarePaginator
    {
        return HabitacionesServices::paginate($this->search, $this->sortBy, $this->numItemsHabitaciones);
    }

    public function resenas()
    {
        return ResenaServices::paginate($this->searchResena, $this->sortBy, $this->numItemsResenas);
    }

    public function hasReview($habitacionId)
    {
        return ResenaServices::all()
            ->where('habitacion_id', $habitacionId)
            ->where('propietarioarrendatario_id', auth()->id())
            ->isNotEmpty();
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
        $this->modalHabitacion = false;
        $this->render();
    }

    public function cancelModal()
    {
        $this->modalHabitacion = false;
    }
}

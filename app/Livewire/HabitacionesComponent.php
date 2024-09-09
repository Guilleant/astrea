<?php

namespace App\Livewire;

use App\Services\HabitacionesServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;
use App\Utils\Globals;
use App\Models\Inmueble;
use App\Models\Caracteristica;
use App\Models\Habitacion;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Mary\Traits\WithMediaSync;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Rule;
use App\Services\InmuebleServices;

class HabitacionesComponent extends Component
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

    public bool $drawer = false;

    public array $sortBy = ['column' => 'descripcion', 'direction' => 'asc'];

    public $headers;
    public $step = 1;
    public $data;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    public $personalWidth = Globals::W_7XL;
    protected $listeners = ['resetComponent', 'cancelModal'];

    //Para controlar el modal de creación y edición
    public $openmodaladdhabitacion = false;
    public $openmodalVer = false;
    public $idEdit = null;
    public $idmodalcreate;
    public $inmueble;
    public $caracteristicas = [];
    public $caracteristicasHabitacion = [];
    public $datosinmueble;
    public $habitaciones;
    public $habitacion;
    public $galeria = [];
    public $directorio = [];
    public $CaracteristicasModal;

    public $openmodalvaloracion;
    public $idmodalvaloracion;

    public $openmodalcaracteristica;
    public $idmodalcaracteristica;

    #[Rule('required|numeric', as: 'precio',  message: 'El :attribute es obligatorio')]
    public $precio;

    #[Rule(['imagenes.*' => 'image|max:5000'])]
    public $imagenes = [];

    #[Validate('required', as: 'inmueble',  message: 'El :attribute es obligatorio')]
    public $inmueble_id;

    #[Validate('required', as: 'descripción',  message: 'La :attribute es obligatorio')]
    public $descripcionHabitacion;

    public function openModalAddHabitacion($idEdit = null)
    {
        $this->idEdit = !$idEdit ? null : $this->idEdit;
        $this->openmodaladdhabitacion = true;
        $this->idmodalcreate = rand();
    }
    public function openModalVer($id)
    {

        $this->habitacion =  Habitacion::with(['inmueble', 'caracteristicas', 'galeria'])->find($id);
        $this->openmodalVer = true;
        $this->idmodalcreate = rand();
    }

    // public function openModalCaracteristicas($id)
    // {
    //     $this->CaracteristicasModal = true;
    //     $this->idEdit = $id;
    //     $this->data = Habitacion::with(['inmueble', 'caracteristicas', 'galeria'])->find($id);
    //     $this->caracteristicasHabitacion = [];
    //     foreach ($this->data->caracteristicas as $caracteristica) {
    //         $this->caracteristicasHabitacion[$caracteristica->caracteristica_id] = $caracteristica->descripcion;
    //     }
    // }

    public function saveCaracteristicas()
    {
        $resp = HabitacionesServices::saveCaracteristicas($this->idEdit, $this->caracteristicasHabitacion);

        if ($resp['success']) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", position: 'toast-bottom');
        }
        $this->CaracteristicasModal = false;
    }

    public function openModalValoraciones($id)
    {
        $this->openmodalvaloracion = true;
        $this->idEdit = $id;
        $this->idmodalvaloracion = uniqid();
    }

    public function openModalCaracteristicas($id)
    {
        $this->openmodalcaracteristica = true;
        $this->idEdit = $id;
        $this->idmodalcaracteristica = uniqid();
    }

    public function mount()
    {

        $this->caracteristicas = Caracteristica::all();
        $this->headers = $this->headers();
        $this->numItems = $this->items[0]['id'];
        $this->inmueble = $this->getInmuebles();
        $this->habitaciones = Habitacion::all();
        $this->directorio = uniqid();
    }

    public function render()
    {
        $rows = $this->rows();
        // dd($rows);
        return view('livewire.componentes.publica.habitaciones-component', compact('rows'));
    }
    public function infoHabitacion()
    {
        $this->data = [
            'id' => $this->idEdit,
            'inmueble_id' => $this->inmueble_id,
            'descripcion' => $this->descripcionHabitacion,
            'precio' => $this->precio,
        ];

        $this->next();
        # return $this->data;
    }

    public function guardar()
    {
        $this->validate();

        # dd($this->data);
        $resp = HabitacionesServices::upsert($this->data);

        if ($resp['success']) {
            $this->reset(['openmodaladdhabitacion', 'openmodalVer']);
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->reset(['openmodaladdhabitacion', 'openmodalVer']);
            $this->error("Error al Guardar", position: 'toast-bottom');
        }
    }
    public function edit($id)
    {
        $this->step = 1;
        $this->idEdit = $id;
        $this->data = Habitacion::with(['inmueble', 'caracteristicas', 'galeria'])->find($id);
        $this->descripcionHabitacion = $this->data->descripcion;
        $this->inmueble_id = $this->data->inmueble_id;
        $this->caracteristicasHabitacion = [];
        foreach ($this->data->caracteristicas as $caracteristica) {
            $this->caracteristicasHabitacion[$caracteristica->caracteristica_id] = $caracteristica->descripcion;
        }
        $this->galeria = $this->data->galeria->pluck('rutafoto')->toArray();


        $this->openModalAddHabitacion($id);
    }


    public function updatedImagenes()
    {
        $this->validate([
            'imagenes.*' => 'image|max:1024', // 1MB Max
        ]);

        foreach ($this->imagenes as $imagen) {
            $this->galeria[] = $imagen;
        }
        $this->imagenes = []; // Limpiar después de procesar
    }

    public function removeImage($index)
    {
        unset($this->galeria[$index]);
        $this->galeria = array_values($this->galeria); // Reindexar el array
    }

    public function guardarFotos()
    {
        $paths = [];
        foreach ($this->galeria as $imagen) {
            if ($imagen instanceof \Illuminate\Http\UploadedFile) {
                // $path = $imagen->store('public/habitaciones/' . $this->directorio);
                $path = $imagen->storeAs('habitaciones', $this->directorio.'.'.$imagen->extension(), 'public');
                $paths[] = $path;
            } else {
                $paths[] = $imagen; // Ya es una ruta de almacenamiento
            }
        }



        $this->galeria = $paths;
        $this->data['galeria'] = $paths;
        # dd($this->data);
        $this->guardar();
    }



    public function next()
    {
        $this->step++;
    }

    public function prev()
    {
        $this->step--;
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
        $resp = habitacionesServices::delete($this->idDelete);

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

            ['key' => 'descripcion', 'label' => 'Habitación', 'class' => 'w-64'],
            ['key' => 'descripcioninmueble', 'label' => 'Inmueble', 'class' => 'w-24'],
            ['key' => 'estado', 'label' => 'Estado', 'class' => 'w-24'],
        ];
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        if (Auth::user()->hasRole('Administrador')) {
            return  habitacionesServices::paginate($this->search, $this->sortBy, $this->numItems);
        } else {
            return  habitacionesServices::paginateByUser($this->search, $this->sortBy, $this->numItems);
        }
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
        $this->openmodaladdhabitacion = false;
        $this->render();
    }

    private function getInmuebles()
    {

        // $data = Inmueble::all();
        $data = InmuebleServices::inmueblesByRole($this->search, $this->sortBy)->get();

        return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['descripcion']
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione un inmueble'
            ])
            ->toArray();
    }

    public function cancel()
    {
        $this->reset(['openmodaladdhabitacion', 'openmodalVer', 'CaracteristicasModal']);
    }

    public function changeState($id, $estado)
    {
        HabitacionesServices::changeState($id, $estado);
    }

    public function cancelModal()
    {
        $this->idEdit = null;
    }
}

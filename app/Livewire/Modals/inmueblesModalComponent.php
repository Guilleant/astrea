<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\InmuebleForm;
use App\Models\Caracteristica;
use App\Models\ciudad;
use App\Models\Inmueble;
use App\Models\Servicio;
use App\Services\InmuebleServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;
use Livewire\Attributes\Rule;
use Livewire\WithFileUploads;
use Mary\Traits\WithMediaSync;
use Illuminate\Support\Collection;
use App\Services\CategoriaServices;

class InmueblesModalComponent extends Component
{
    use Toast;

    use WithFileUploads, WithMediaSync;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_7XL;
    public int $step = 1;
    public InmuebleForm $form;
    public ?Inmueble $modelItem = null;
    public Inmueble $inmueble;
    public ciudad $ciudad;

    #[Rule(['imagenes.*' => 'image|max:5000'])]
    public array $imagenes = [];

    #[Rule('required')]
    public Collection $galeria;

    #[Rule('required|max:2000')]
    public $documentos = [];

    public function __construct()
    {
        $this->inmueble = new Inmueble();
        $this->galeria = collect();
    }

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->openmodalcreate = $openmodalcreate;


        if ($idEdit) {
            $modelItem = InmuebleServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setInmueble($modelItem);
            }
        }
    }

    public function render()
    {
        $categorias = $this->categorias();
        $ciudades = $this->ciudades();
        $servicios = $this->servicios();

        return view('livewire.modals.inmuebles-modal-component', [
            'categorias' => $categorias, 'ciudades' => $ciudades, 'servicios' => $servicios, 'caracteristicas' => $this->caracteristicas()
        ]);
    }
    private function caracteristicas()
    {
        return  Caracteristica::all();

        /* return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['nombre']
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione categoría'
            ])
            ->toArray(); */
    }
    private function categorias()
    {
        $data = CategoriaServices::all();

        return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['nombre']
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione categoría'
            ])
            ->toArray();
    }
    private function ciudades()
    {
        $data = Ciudad::all();

        return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['nombre']
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione ciudad'
            ])
            ->toArray();
    }
    private function servicios()
    {
       $data = Servicio::all();

        return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['nombre']
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione servicio'
            ])
            ->toArray();
    }
    public function save()
    {
        $data['imagenes'] = $this->imagenes;
        $data['documentos'] = $this->documentos;
        $resp = $this->form->save($data);


     if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            $this->error("Error al Guardar", $resp->getData()->message, position: 'toast-bottom');
        }

        $this->dispatch(['resetComponent']);
        $this->reset(['openmodalcreate']);   
    }
   
    public function cancel()
    {
        $this->reset(['openmodalcreate']);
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

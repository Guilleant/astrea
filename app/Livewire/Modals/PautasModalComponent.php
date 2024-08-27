<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\PautaForm;
use App\Livewire\Forms\PlanForm;
use App\Livewire\PautasComponent;
use App\Models\Pauta;
use App\Services\HabitacionesServices;
use App\Services\PautaServices;
use App\Services\PlanServices;
use App\Utils\Globals;
use Carbon\Carbon;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Mary\Traits\Toast;


class PautasModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_3XL;

    public PautaForm $form;
    //public ?Pauta $modelItem = null;

    public $plans;
    public $dias;
    public $fechaInicio;
    public $fechaFin;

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

    public array $sortBy = ['column' => 'descripcion', 'direction' => 'asc'];

    public $headers;

    public array $selected = [];

    public int $step = 1;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = PautaServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setPauta($modelItem);
            }
        }

        //Iniciar valores por defecto de los campos del form
        $this->dias = 15;
        $this->fechaInicio = Carbon::now()->format('Y-m-d');
        $this->updated('dias');

        $this->headers = $this->headers();
        $this->numItems = $this->items[0]['id'];
    }

    public function render()
    {
        $this->plans = PlanServices::allSelect();
        $rows = $this->rows();
        return view('livewire.modals.pautas-modal-component', compact('rows'));
    }

    public function save()
    {
        dd($this->selected);

        $resp = $this->form->save();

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
        $this->dispatch(['cancelModal'])->to(PautasComponent::class);
    }

    public function updated($property)
    {
        if ($property === 'dias') {
            $date = Carbon::parse($this->fechaInicio);
            $this->fechaFin = $date->addDay($this->dias)->format('Y-m-d');
        } elseif ($property === 'fechaInicio' || $property === 'fechaFin') {
            $date1 = Carbon::parse($this->fechaInicio);
            $date2 = Carbon::parse($this->fechaFin);
            $this->dias = $date1->diffInDays($date2);
        }

        $this->form->dias = $this->dias;
        $this->form->fechaInicio = $this->fechaInicio;
        $this->form->fechaFin = $this->fechaFin;
    }

    public function rows(): LengthAwarePaginator
    {
        $user = Auth::user();
        if ($user->hasRole('Pautar')) {
            return  HabitacionesServices::paginateByUser($this->search, $this->sortBy, $this->numItems);
        }

        if (Auth::user()->hasRole('Administrador')) {
            return  HabitacionesServices::paginate($this->search, $this->sortBy, $this->numItems);
        }
    }

    public function headers(): array
    {
        return [
            ['key' => 'descripcion', 'label' => 'Descripción', 'class' => 'w-20']
        ];
    }

    public function prev()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function next()
    {
        if ($this->step < 3) {
            $this->step++;
        }
    }
}

<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\PropietarioarrendatarioForm;
use App\Models\Propietarioarrendatario;
use App\Services\GrupoServices;
use App\Services\PropietarioarrendatarioServices;
use App\Services\TipoidentificacionServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;
use Symfony\Component\CssSelector\XPath\Extension\FunctionExtension;

class PropietarioarrendatariosModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_3XL;

    public PropietarioarrendatarioForm $form;
    public ?Propietarioarrendatario $modelItem = null;

    public $groups;
    public $tipoIdentificacions;
    public $types = [
        [
            'id' => 'Externo',
            'name' => 'Externo'
        ],
        [
            'id' => 'Arrendatario',
            'name' => 'Arrendatario'
        ],
        [
            'id' => 'Propietario',
            'name' => 'Propietario'
        ],
        [
            'id' => 'Pautar',
            'name' => 'Pautar'
        ]
    ];

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;
        $this->loadCreateForm();

        if ($idEdit) {
            $modelItem = PropietarioarrendatarioServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setPropietarioarrendatario($modelItem);
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.propietarioarrendatarios-modal-component');
    }

    public function loadCreateForm()
    {
        $this->tipoIdentificacions = $this->tipoIdentificaciones();
        $this->groups = $this->grupos();
        // $this->types = $this->tipos();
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

    public function save()
    {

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
    }
}

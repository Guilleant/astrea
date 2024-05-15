<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\CategoriaForm;
use App\Models\Categoria;
use App\Services\CategoriaServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;


class CategoriaModalComponent extends Component
{
    use Toast;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_MD;

    public CategoriaForm $form;
    public ?Categoria $modelItem = null;

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->$openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $modelItem = CategoriaServices::getById($idEdit);

            if ($modelItem && $modelItem->exists) {
                $this->form->setCategoria($modelItem);
            }
        }
    }

    public function render()
    {
        $categorias = $this->categorias();

        return view('livewire.modals.categoria-modal-component', compact('categorias'));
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

    public function save()
    {

        $resp = $this->form->save();

        if ($resp->getStatusCode() == 200) {
            $this->success("Guardado", position: 'toast-bottom');
        } else {
            dd($resp->getData()->message);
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

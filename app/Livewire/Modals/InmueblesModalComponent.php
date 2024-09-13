<?php

namespace App\Livewire\Modals;

use App\Livewire\Forms\InmuebleForm;
use App\Models\Caracteristica;
use App\Models\Inmueble;
use App\Models\RegionDepartamentoMunicipio;
use App\Models\Servicio;
use App\Services\InmuebleServices;
use App\Utils\Globals;
use Livewire\Component;
use Mary\Traits\Toast;
use Livewire\WithFileUploads;
use Mary\Traits\WithMediaSync;
use App\Services\CategoriaServices;
use App\Services\RegionDepartamentoMunicipioServices;
use Livewire\Attributes\On;

class InmueblesModalComponent extends Component
{
    use Toast;
    use WithFileUploads, WithMediaSync;

    public $openmodalcreate = false;
    public $personalWidth = Globals::W_7XL;
    public int $step = 1;
    public InmuebleForm $form;
    public ?Inmueble $modelItem = null;
    public RegionDepartamentoMunicipio $ciudad;

    public $galeria = [];
    public $imagen;
    public $nuevaImagen = null;
    public $nuevosDocumentos = [];
    public $ubicacionGps = [];

    public $isEditingImage = false;
    public array $editingDocument = [];

    public function mount($openmodalcreate, $idEdit = null): void
    {
        $this->openmodalcreate = $openmodalcreate;

        if ($idEdit) {
            $this->modelItem = InmuebleServices::getById($idEdit);

            if ($this->modelItem && $this->modelItem->exists) {
                $this->form->setInmueble($this->modelItem);
                $this->imagen = $this->modelItem->galeria[0]->rutafoto;
            }
        }
    }

    public function render()
    {
        return view('livewire.modals.inmuebles-modal-component', [
            'categorias' => $this->categorias(),
            'ciudades' => $this->ciudades(),
            'caracteristicas' => $this->caracteristicas(),
        ]);
    }

    private function caracteristicas()
    {
        return Caracteristica::all();
    }

    private function categorias()
    {
        $data = CategoriaServices::all();

        return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['nombre'],
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione categoría',
            ])
            ->toArray();
    }

    private function ciudades()
    {
        $data = RegionDepartamentoMunicipioServices::all();

        return collect($data->toArray())
            ->map(function ($item) {
                return [
                    'id' => $item['id'],
                    'name' => $item['nombre_municipio'],
                ];
            })
            ->prepend([
                'id' => 0,
                'name' => 'Seleccione ciudad',
            ])
            ->toArray();
    }

    #[On('coordinatesUpdated')]
    public function coordinatesUpdated($data)
    {
        $this->ubicacionGps = $data;
    }

    public function info()
    {
        if ($this->form->info()) {
            $this->next();
        }
    }

    public function fotos()
    {
        $dataImage = $this->nuevaImagen ?? $this->imagen;
        $imagen = is_string($dataImage) ? null : $dataImage;

        $this->form->guardarFoto($imagen);
        $this->next();
    }

    public function updateImage()
    {
        $this->isEditingImage = true;
    }

    public function updateDocument($index)
    {
        $this->editingDocument[$index] = true;
        $this->nuevosDocumentos[$index] = null;
    }


    public function save($edit = false)
    {
        // Procesar los documentos
        foreach ($this->nuevosDocumentos as $key => $nuevoDocumento) {
            if ($this->editingDocument[$key]) {
                $this->form->guardarDocumento($nuevoDocumento, $key);
            }
        }

        $resp = $this->form->save($edit);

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

    public function removeImage()
    {
        $this->imagen = null;
    }
}

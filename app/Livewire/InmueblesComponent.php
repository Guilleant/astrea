<?php

namespace App\Livewire;

use App\Models\contrato;
use App\Models\contratoinmueble;
use App\Models\Inmueble;
use App\Services\inmuebleServices;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;
use Livewire\Attributes\Layout;
use App\Utils\Globals;
use PhpParser\Node\Stmt\Echo_;

class InmueblesComponent extends Component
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

    public $idVer = null;

    public bool $drawer = false;

    public array $sortBy = ['column' => 'descripcion', 'direction' => 'asc'];

    public $headers;


    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    protected $listeners = ['resetComponent'];

    //Para controlar el modal de creación y edición
    public $openmodalcreate = false;
    public $idmodalcreate;

    public $personalWidth = Globals::W_7XL;

    public $openmodalVer = false;
    public $idmodalVer;

    public $openmodalContrato = false;
    public $idmodalContrato;

    public $idEdit = null;
    public $inmueble = null;

    public $documentocontrato;




    public function openModalCreate()
    {
        $this->openmodalcreate = true;
        $this->idmodalcreate = rand();
    }
    public function openModalContrato()
    {
        $this->openmodalContrato = true;
        $this->idmodalContrato = rand();
    }
    public function openModalVer($id)
    {
        $this->idEdit = $id;
        $this->inmueble = Inmueble::find($id);
        $this->openmodalVer = true;
        $this->idmodalVer = rand();
    }

    public function edit($id)
    {
        $this->idEdit = $id;
        $this->openModalCreate();
    }
    public function contrato($id)
    {
        /*   $this->idEdit = $id;
        $this->openModalContrato(); */

        $this->documentocontrato = contratoinmueble::where('inmueble_id', $id)->get();

        $cuerpocontrato = contrato::find($this->documentocontrato[0]->contrato_id);
        $cuerpocontrato = $cuerpocontrato['cuerpocontrato'];

        $inmueble = Inmueble::with('propietarioArrendatario')->findOrFail($id);


        $propietario = $inmueble->propietarioArrendatario;

        #  dd($propietario);
        #dd($inmueble);
        preg_match_all('/\[\[(.*?)\]\]/', $cuerpocontrato, $matches);

        // $matches[1] contendrá las variables encontradas
        $variables = $matches[1];

        
        foreach ($variables as $key => $variable) {

            switch ($variable) {
                case 'Nombre del inmueble':

                    $replacements[$variable] = $inmueble->descripcion; 
                    break;
                case 'Direccion del inmueble':
                    $replacements[$variable] = $inmueble->direccion;
                    break;
                case 'Numero de matricula':
                    $replacements[$variable] = $inmueble->matricula;
                    break;
                case 'Arrendador':
                    $replacements[$variable] = 'juan perez';
                    break;
                case 'Documento arrendador':
                    $replacements[$variable] = '123456789';
                    break;
                case 'Arrendatario':
                    $replacements[$variable] = $propietario->razonsocial;
                    break;
                case 'Documento arrendatario':
                    $replacements[$variable] = $propietario->nroidentificacion;
                    break;
                case 'Duracion':
                    $replacements[$variable] = '12 meses';
                    break;
                case 'Fecha de inicio':
                    $replacements[$variable] = '12/12/2021';
                    break;
                case 'Fecha de vencimiento':
                    $replacements[$variable] = '12/12/2022';
                    break;
                case 'Valor del contrato':
                    $replacements[$variable] = $inmueble->canon;
                    break;
                case 'Valor de administracion':
                    $replacements[$variable] = $inmueble->administracion;
                    break;
                    
                default:
                    $replacements[$variable] = '';
                    break;
            }
            foreach ($replacements as $key => $value) {
                $cuerpocontrato = str_replace("[[" . $key . "]]", $value, $cuerpocontrato);
            }
        }

        dd($cuerpocontrato);
    }

    public function cancel()
    {
        $this->reset(['openmodalcreate', 'openmodalVer', 'openmodalContrato']);
    }
    //Fin Para controlar el modal de creación y edición

    public function mount()
    {
        $this->headers = $this->headers();
        $this->numItems = $this->items[0]['id'];
    }
    #[Layout('components.layouts.publica')]
    public function render()
    {
        $rows = $this->rows();
        return view('livewire.componentes.public.inmuebles-component', compact('rows'));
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
        $resp = inmuebleServices::delete($this->idDelete);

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
            ['key' => 'descripcion', 'label' => 'Nombre', 'class' => 'w-64'],
            ['key' => 'direccion', 'label' => 'Dirección', 'class' => 'w-20'],
            ['key' => 'estado', 'label' => 'Estado', 'class' => 'w-20'],
        ];
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        return  inmuebleServices::paginate($this->search, $this->sortBy, $this->numItems);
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

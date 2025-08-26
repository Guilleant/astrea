<?php

namespace App\Livewire;

use App\Services\CertificadoDompdfServices;
use App\Services\RespuestasolicitudServices;
use App\Services\SueloServices;
use Carbon\Carbon;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class SuelosComponent extends Component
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

    public array $sortBy = ['column' => 'solicitante_id', 'direction' => 'asc'];

    public $headers;

    //Para abrir los modales
    public $openmodaldelete = false;
    public $idDelete = null;

    protected $listeners = ['resetComponent', 'cancelModal'];

    //Para controlar el modal de creación y edición
    public $openmodalcreatesuelo = false;
    public $idEditsuelo = null;
    public $idmodalcreate;

    public function openModalCreate($id = null)
    {
        $this->idEditsuelo = $id;
        $this->openmodalcreatesuelo = true;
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
        return view('livewire.suelos-component', compact('rows'));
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
        $resp = SueloServices::delete($this->idDelete);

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
            ['key' => 'establecimientoEvento.razonSocial_Evento', 'label' => 'Establecimiento', 'class' => 'w-20'],
            ['key' => 'solicitante.nombreSolicitante', 'label' => 'Solicitante', 'class' => 'w-20'],
            ['key' => 'predio.ref_larga', 'label' => 'Predio', 'class' => 'w-20'],
            ['key' => 'tiempo', 'label' => 'Tiempo', 'class' => 'w-40'],
            ['key' => 'respuesta', 'label' => 'Estado', 'class' => 'w-20']
        ];
    }

    /**
     * Obtener datos de la fila de la tabla
     */
    public function rows(): LengthAwarePaginator
    {
        return  SueloServices::paginate($this->search, $this->sortBy, $this->numItems);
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
        $this->openmodalcreatesuelo = false;
        $this->render();
    }

    public function cancelModal()
    {
        $this->idEditsuelo = null;
    }

    public function puedeResponder($idsuelo)
    {
        return SueloServices::puedeResponder($idsuelo);
    }

    public function isAprobado($idsuelo = 0)
    {
        return SueloServices::isAprobado($idsuelo);
    }
    public function generarCertificadoSuelo($idsuelo = 0)
    {
        $this->generarPdfSuelo($idsuelo);
    }

    public function generarPdfSuelo($idsuelo)
    {
        try {
            $respuesta = RespuestasolicitudServices::getBySueloId($idsuelo);
            if ($respuesta) {
                $data = [
                    'numero' => $respuesta->id,
                    'establecimiento' => $respuesta->suelo->establecimientoEvento->razonSocial_Evento,
                    'direccion' => $respuesta->suelo->establecimientoEvento->direccionEstablecimiento_Evento,
                    'area' => $respuesta->area->nombreArea,
                    'usoprincipal' => $respuesta->actividad->descripcionNorma,
                    'usocomplementario' => $respuesta->cuadro->permitidos,
                    'usorestringido' => $respuesta->cuadro->condicionados,
                    'usoprohibido' => $respuesta->cuadro->altoImpacto,
                    'nombresolicitante' => $respuesta->suelo->solicitante->nombreSolicitante,
                    'identificacionsolicitante' => $respuesta->suelo->solicitante->tipoidentificacion->abreviaturaTipoIdentificacion . ' ' . $respuesta->suelo->solicitante->nroIdentificacion,
                    'secretario' => $respuesta->firmasecretario->nombreFirma,
                    'cargosecretario' => $respuesta->firmasecretario->cargoFirma,
                    'firmasecretario' => $respuesta->firmasecretario->rutaFirma,
                    'elabora' => $respuesta->firmaelabora->nombreFirma,
                    'cargoelabora' => $respuesta->firmaelabora->cargoFirma,
                    'firmaelabora' => $respuesta->firmaelabora->rutaFirma,
                    'aprueba' => $respuesta->firmaaprueba->nombreFirma,
                    'cargoaprueba' => $respuesta->firmaaprueba->cargoFirma,
                    'firmaaprueba' => $respuesta->firmaaprueba->rutaFirma,
                    'fechafirma' => $this->formatoFecha($respuesta->updated_at),
                    'fechafinal' => $respuesta->updated_at->format('d-m-Y')
                ];

                $service = new CertificadoDompdfServices();
                $relativePath = $service->generarCertificado($data);

                // URL pública para abrir en navegador
                $url = asset("storage/{$relativePath}");

                // si se llama desde Livewire
                $this->dispatch('open-pdf', url: $url);

                // Retornar el path completo en el servidor
                $path = storage_path("app/public/{$relativePath}");

                // En este punto ya tienes el archivo PDF en storage/app/public/
                // Luego aquí lo podrías adjuntar y enviar por correo
                // Ejemplo: Mail::to(...)->send(new CertificadoMail($path));

                $this->success("Certificado generado", position: 'toast-bottom');
            } else {
                $this->warning("Aún no hay respuesta", position: 'toast-bottom');
            }
        } catch (Exception $th) {
            $this->error("Problemas al generar el Certificado", position: 'toast-bottom');
        }
    }

    public function formatoFecha($fecha, $tipo = 1)
    {
        // Array con los números en letras (puedes extender si necesitas más de 31)
        $numerosEnLetras = [
            1 => 'uno',
            2 => 'dos',
            3 => 'tres',
            4 => 'cuatro',
            5 => 'cinco',
            6 => 'seis',
            7 => 'siete',
            8 => 'ocho',
            9 => 'nueve',
            10 => 'diez',
            11 => 'once',
            12 => 'doce',
            13 => 'trece',
            14 => 'catorce',
            15 => 'quince',
            16 => 'dieciséis',
            17 => 'diecisiete',
            18 => 'dieciocho',
            19 => 'diecinueve',
            20 => 'veinte',
            21 => 'veintiuno',
            22 => 'veintidós',
            23 => 'veintitrés',
            24 => 'veinticuatro',
            25 => 'veinticinco',
            26 => 'veintiséis',
            27 => 'veintisiete',
            28 => 'veintiocho',
            29 => 'veintinueve',
            30 => 'treinta',
            31 => 'treinta y uno'
        ];

        // Crear objeto Carbon
        $fecha_objeto = Carbon::parse($fecha)->locale('es');

        // Día en número
        $dia = $fecha_objeto->day;

        // Día en texto
        $diaTexto = $numerosEnLetras[$dia] ?? $dia;

        // Mes y año
        $mes = $fecha_objeto->translatedFormat('F'); // mes en español
        $anio = $fecha_objeto->year;

        // Construcción final
        return "{$diaTexto} ({$dia}) días del mes de {$mes} de {$anio}";
    }
}

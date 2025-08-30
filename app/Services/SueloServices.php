<?php

namespace App\Services;

use App\Models\Establecimientoevento;
use App\Models\Solicitante;
use App\Models\Suelo;
use App\Utils\Globals;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class SueloServices
{
    use WithPagination;

    /**
     * Create a new service instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public static function upsert($data)
    {
        DB::beginTransaction();
        try {

            if (!$data['solicitante_id']) {
                $datasol = [
                    'id' => $data['id'],
                    'tipoidentificacion_id' => $data['tipoidentificacion_id2'],
                    'nroIdentificacion' => $data['nroIdentificacion'],
                    'nombreSolicitante' => $data['nombreSolicitante'],
                    'ultimaDireccionSolicitante' => $data['ultimaDireccionSolicitante'],
                ];

                $registrosol = Solicitante::updateOrCreate(
                    [
                        'id' => $datasol['id']
                    ],
                    $datasol,
                );
            } else {
                $registrosol = Solicitante::find($data['solicitante_id']);
            }

            if (!$data['establecimientoEvento_id']) {
                $dataest = [
                    'id' => $data['id'],
                    'razonSocial_Evento' => $data['razonSocial_Evento'],
                    'tipoidentificacion_id' => $data['tipoidentificacion_id'],
                    'identificacionRepresentante' => $data['identificacionRepresentante'],
                    'nombreRepresentante' => $data['nombreRepresentante'],
                    'direccionEstablecimiento_Evento' => $data['direccionEstablecimiento_Evento'],
                ];

                $registroest = Establecimientoevento::updateOrCreate(
                    [
                        'id' => $dataest['id']
                    ],
                    $dataest,
                );

                $data['establecimientoEvento_id'] = $registroest->id;
            }

            $datasuelo = [
                'id' => $data['id'],
                'tipoSolicitud' => $data['tipoSolicitud'],
                'establecimientoEvento_id' => $data['establecimientoEvento_id'],
                'solicitante_id' => $registrosol->id,
                'predio_id' => $data['predio_id'],
                'telefonoNotificacion' => $data['telefonoNotificacion'],
                'correoNotificacion' => $data['correoNotificacion'],
                'objetivo' => $data['objetivo'],
                'pretenciones' => $data['pretenciones'],
            ];

            $registrosuelo = Suelo::updateOrCreate(
                [
                    'id' => $datasuelo['id']
                ],
                $datasuelo,
            );

            $paths = [];
            $exts = [];

            if (isset($data['file'])) {
                if (is_array($data['file'])) {
                    foreach ($data['file'] as $key => $item) {
                        $path = $item->storeAs('suelos', uniqid() . '.' . $item->extension(), 'public');
                        $paths[] = $path;
                        $exts[$path] = $item->extension();
                    }
                } else {
                    $path = $data['file']->storeAs('suelos', uniqid() . '.' . $data['file']->extension(), 'public');
                    $paths[] = $path;
                    $exts[$path] = $data['file']->extension();
                }
            }

            foreach ($paths as $path) {
                $datadocs = [
                    'id' => null,
                    'suelo_id' => $registrosuelo->id,
                    'rutaDocumentoEntregado' => $path,
                ];

                $registrodoc = DocumentoentregadosueloServices::upsert($datadocs);
            }

            DB::commit();

            // return response()->json(['message' => 'OK'], 200);
            $datanot = [
                'title' => 'Solicitud de uso de suelo Creada',
                'body' => 'Han solicitado la expedición de un certificado de uso de suelo.',
                'url' => route('respondersuelos', $registrosuelo->id),
                'rolnotificacion' => ['ProyectaSuelo']
            ];

            $resp = Globals::usoSueloNotificacion($datanot);

            return response()->json(['message' => 'Ok.<br>' . $resp->getData()->message], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id)
    {
        return Suelo::find($id);
    }

    public static function all()
    {
        return Suelo::all();
    }

    public static function first()
    {
        return Suelo::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Suelo::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        $estados = self::getEstadosByRoles();

        return Suelo::with('respuesta')
            ->where(function ($q) use ($search) {
                $q->where('solicitante_id', 'like', '%' . $search . '%')
                    ->orWhere('predio_id', 'like', '%' . $search . '%');
            })
            ->where(function ($q) use ($estados) {
                if (in_array('Proyectar', $estados) && in_array('Proyectado', $estados)) {
                    // Suelos sin respuesta O con respuesta en esos estados
                    $q->whereDoesntHave('respuesta')
                        ->orWhereHas('respuesta', function ($sub) use ($estados) {
                            $sub->whereIn('estado', $estados);
                        });
                } else {
                    // Solo suelos con respuesta en los estados dados
                    $q->whereHas('respuesta', function ($sub) use ($estados) {
                        $sub->whereIn('estado', $estados);
                    });
                }
            })
            ->orderByRaw('CASE WHEN NOT EXISTS (
                        SELECT 1 FROM respuestasolicituds r 
                        WHERE r.suelo_id = suelos.id
                    ) THEN 0 ELSE 1 END ASC')
            ->orderBy('created_at', 'asc')
            ->paginate($numItems);
    }

    public static function puedeResponder($idsuelo = 0)
    {
        $suelo = SueloServices::getById($idsuelo);
        $estado = $suelo->respuesta ? $suelo->respuesta->estado : null;

        if ($suelo) {
            if ($estado != 'Aprobado') {
                if ((Auth::user()->hasRole('ProyectaSuelo') &&  (!$suelo->respuesta || $estado == 'Verificar')) ||
                    (Auth::user()->hasRole('RevisaSuelo') && ($estado == 'Proyectado' || $estado == 'Revisar')) ||
                    (Auth::user()->hasRole('ApruebaSuelo') && ($estado == 'Revisado' || $estado == 'Aprobar'))
                ) {
                    return true;
                }
            }
        }
        return false;
    }

    public static function isAprobado($idsuelo = 0)
    {
        $suelo = SueloServices::getById($idsuelo);
        $estado = $suelo->respuesta ? $suelo->respuesta->estado : null;

        if ($suelo && $estado) {
            if ($estado == 'Aprobado') {
                return true;
            }
        }
        return false;
    }

    public static function getEstadosByRoles()
    {
        if (Auth::user()->hasRole('ProyectaSuelo')) {
            return ['Verificar', 'Proyectar', 'Proyectado', 'Aprobado'];
        }

        if (Auth::user()->hasRole('RevisaSuelo')) {
            return ['Proyectado', 'Revisar', 'Revisado', 'Aprobado'];
        }

        if (Auth::user()->hasRole('ApruebaSuelo')) {
            return ['Revisado', 'Aprobar', 'Aprobado'];
        }

        if (Auth::user()->hasRole(['Super', 'Administrador'])) {
            return ['Verificar', 'Proyectar', 'Proyectado', 'Revisar', 'Revisado', 'Aprobar', 'Aprobado'];
        }
    }
}

<?php

namespace App\Services;

use App\Models\Solicitante;
use App\Models\Solicitudrecibo;
use App\Utils\Globals;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class SolicitudreciboServices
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

            $datarecibo = [
                'id' => $data['id'],
                'tipoSolicitud' => $data['tipoSolicitud'],
                'solicitante_id' => $registrosol->id,
                'telefonoNotificacion' => $data['telefonoNotificacion'],
                'correoNotificacion' => $data['correoNotificacion'],
                'observaciones' => $data['observaciones'],
            ];

            $registro = Solicitudrecibo::updateOrCreate(
                [
                    'id' => $datarecibo['id']
                ],
                $datarecibo,
            );
            DB::commit();

            $datanot = [
                'title' => 'Solicitud de recibo Creada',
                'body' => 'Han solicitado la expedición de un recibo.',
                'url' => route('respondersolicitudrecibos', $registro->id),
                'rolnotificacion' => ['ProyectaSuelo']
            ];

            $resp = Globals::usoSueloNotificacion($datanot);

            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id)
    {
        return Solicitudrecibo::find($id);
    }

    public static function all()
    {
        return Solicitudrecibo::all();
    }

    public static function first()
    {
        return Solicitudrecibo::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Solicitudrecibo::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Solicitudrecibo::with('respuesta')
            ->where(function ($q) use ($search) {
                $q->where('solicitante_id', 'like', '%' . $search . '%');
                // ->orWhere('predio_id', 'like', '%' . $search . '%');
            })
            ->orderByRaw('CASE WHEN NOT EXISTS (
                        SELECT 1 FROM respuestasolicitudrecibos r 
                        WHERE r.solicitudrecibo_id = solicitudrecibos.id
                    ) THEN 0 ELSE 1 END ASC')
            ->orderBy('created_at', 'asc')
            ->paginate($numItems);
    }

    public static function puedeResponder($idrecibo = 0)
    {
        $recibo = SolicitudreciboServices::getById($idrecibo);
        $estado = $recibo->respuesta ? $recibo->respuesta->estado : null;

        if ($recibo) {
            if ($estado != 'Aprobado') {
                if ((Auth::user()->hasRole('ProyectaSuelo') &&  (!$recibo->respuesta || $estado == 'Solicitar'))) {
                    return true;
                }
            }
        }
        return false;
    }

    public static function isAprobado($idsuelo = 0)
    {
        $suelo = SolicitudreciboServices::getById($idsuelo);
        $estado = $suelo->respuesta ? $suelo->respuesta->estado : null;

        if ($suelo && $estado) {
            if ($estado == 'Entregado') {
                return true;
            }
        }
        return false;
    }

    public static function getRutaRecibo($idrecibo = 0)
    {
        $recibo = SolicitudreciboServices::getById($idrecibo);
        $ruta = $recibo->respuesta ? $recibo->respuesta->ruta : null;

        return $ruta;
    }
}

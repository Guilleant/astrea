<?php

namespace App\Services;

use App\Mail\UsoSueloMail;
use App\Models\Respuestasolicitud;
use App\Models\Respuestasolicitudestado;
use App\Models\Suelo;
use App\Utils\Globals;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\WithPagination;


class RespuestasolicitudServices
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

            $registro = Respuestasolicitud::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );

            //Almacenar el estado
            Respuestasolicitudestado::create(
                [
                    'respuestasolicitud_id' => $registro->id,
                    'estado' => $data['estado'],
                    'user_id' => Auth::user()->id
                ]
            );

            $mensaje = "";

            //Cuarpo del correo que permite enviar el correo a los solicitantes
            if ($data['estado'] == 'Aprobado') {

                $datanot = [
                    'to' => [$registro->suelo->correoNotificacion],
                    'title' => 'Certificado de uso de suelo creado',
                    'body' => 'Puede descargar el certificado de uso de suelo en el siguiente link. Digite la cédula y presione la tecla <kbd>Tab</kbd>',
                    'url' => route('consultarsolicitudsuelos'),
                ];

                $resp = Globals::sendMailExterno($datanot);

                // exec('php artisan queue:work --stop-when-empty --tries=3 --queue=default > /dev/null 2>&1 &');

                $mensaje .= $resp->getData()->message . '<br>';
            }

            //Proceso por medio del cual se envían
            $datanot = [
                'title' => 'Respuesta de uso de suelo Actualizada',
                'body' => 'Se ha actualizado la respuesta de uso de suelo.',
                'url' => route('respondersuelos', $registro->id),
                'rolnotificacion' => $data['rolnotificacion']
            ];

            $resp = Globals::usoSueloNotificacion($datanot);
            $mensaje .= $resp->getData()->message . '<br>';

            DB::commit();

            return response()->json(['message' => 'OK<br>' . $mensaje], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id)
    {
        return Respuestasolicitud::find($id);
    }

    public static function all()
    {
        return Respuestasolicitud::all();
    }

    public static function first()
    {
        return Respuestasolicitud::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Respuestasolicitud::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Respuestasolicitud::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('suelo_id', 'like', '%' . $search . '%')
            ->orWhere('actividadpot_id', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function getBySueloId(int $id)
    {
        return Respuestasolicitud::where('suelo_id', $id)->first();
    }

    public static function getEstadosPlaneacion(&$estados, &$guardar, &$guardary, &$guardarz)
    {
        $guardar = $guardary = $guardarz = null;

        if (Auth::user()->hasRole(['ProyectaSuelo'])) {
            $estados[] = ['id' => 'Verificar', 'name' => 'Verificar'];
            $estados[] = ['id' => 'Proyectado', 'name' => 'Proyectado'];
            $guardar = 'Verificar';
            $guardary = 'Proyectado';
            $guardarz = null;
        }

        if (Auth::user()->hasRole(['RevisaSuelo'])) {
            $estados[] = ['id' => 'Verificar', 'name' => 'Proyectar'];
            $estados[] = ['id' => 'Revisado', 'name' => 'Revisado'];
            $guardar = 'Revisar';
            $guardary = 'Revisado';
            $guardarz = 'Verificar';
        }

        if (Auth::user()->hasRole(['ApruebaSuelo'])) {
            $estados[] = ['id' => 'Revisar', 'name' => 'Revisar'];
            $estados[] = ['id' => 'Aprobado', 'name' => 'Aprobado'];
            $guardar = 'Aprobar';
            $guardary = 'Aprobado';
            $guardarz = 'Revisar';
        }
    }

    public static function paginateconsulta($search, $nroIdent, $sortBy, $numItems = 5)
    {
        // Si no hay número de identificación → retornar paginador vacío
        if (empty($nroIdent)) {
            return new LengthAwarePaginator([], 0, $numItems);
        }

        // return Respuestasolicitud::with(['suelo.solicitante', 'suelo.establecimientoEvento'])
        //     ->whereHas('suelo.solicitante', function ($q) use ($nroIdent) {
        //         $q->where('nroIdentificacion', $nroIdent);
        //     })
        //     ->whereHas('suelo.establecimientoEvento', function ($q) use ($search) {
        //         $q->where('razonSocial_Evento', 'like', '%' . $search . '%');
        //     })
        //     ->orderBy(
        //         Suelo::select('created_at')
        //             ->whereColumn('suelos.id', 'respuestasolicituds.suelo_id'),
        //         $sortBy['direction'] // solo tomamos la dirección de $sortBy
        //     )
        //     ->paginate($numItems);

        return Suelo::with(['solicitante', 'establecimientoEvento'])
            ->whereHas('solicitante', function ($q) use ($nroIdent) {
                $q->where('nroIdentificacion', $nroIdent);
            })
            ->whereHas('establecimientoEvento', function ($q) use ($search) {
                $q->where('razonSocial_Evento', 'like', '%' . $search . '%');
            })
            ->orderBy(
                'created_at',
                $sortBy['direction'] // solo tomamos la dirección de $sortBy
            )
            ->paginate($numItems);
    }
}

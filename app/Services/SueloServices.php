<?php

namespace App\Services;

use App\Models\Establecimientoevento;
use App\Models\Solicitante;
use App\Models\Suelo;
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
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Suelo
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
        return Suelo::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('solicitante_id', 'like', '%' . $search . '%')
            ->orWhere('predio_id', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }
}

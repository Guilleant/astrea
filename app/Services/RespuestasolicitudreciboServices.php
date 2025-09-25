<?php

namespace App\Services;

use App\Models\Respuestasolicitudrecibo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class RespuestasolicitudreciboServices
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

            $registro = Respuestasolicitudrecibo::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );

            $paths = [];
            $exts = [];

            if (isset($data['file'])) {
                if (is_array($data['file'])) {
                    foreach ($data['file'] as $key => $item) {
                        $path = $item->storeAs('recibos', uniqid() . '.' . $item->extension(), 'public');
                        $paths[] = $path;
                        $exts[$path] = $item->extension();
                    }
                } else {
                    $path = $data['file']->storeAs('recibos', uniqid() . '.' . $data['file']->extension(), 'public');
                    $paths[] = $path;
                    $exts[$path] = $data['file']->extension();
                }

                foreach ($paths as $path) {
                    $registro->ruta = $path;
                    $registro->save();
                }
            }

            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Respuestasolicitudrecibo
    {
        return Respuestasolicitudrecibo::find($id);
    }

    public static function all()
    {
        return Respuestasolicitudrecibo::all();
    }

    public static function first()
    {
        return Respuestasolicitudrecibo::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Respuestasolicitudrecibo::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Respuestasolicitudrecibo::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function getByReciboId(int $id)
    {
        return Respuestasolicitudrecibo::where('solicitudrecibo_id', $id)->first();
    }

    public static function getEstadosPlaneacion(&$estados, &$guardar, &$guardary, &$guardarz)
    {
        $guardar = $guardary = $guardarz = null;

        if (Auth::user()->hasRole(['ProyectaSuelo'])) {
            $estados[] = ['id' => 'Solicitar', 'name' => 'Solicitar'];
            $estados[] = ['id' => 'Rechazado', 'name' => 'Rechazado'];
            $estados[] = ['id' => 'Entregado', 'name' => 'Entregado'];
            $guardar = 'Rechazado';
            $guardary = 'Entregado';
            $guardarz = null;
        }
    }
}

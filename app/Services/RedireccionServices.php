<?php

namespace App\Services;

use App\Models\Redireccion;
use App\Utils\Globals;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class RedireccionServices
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

            $registro = Redireccion::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );

            $proceso = ProcesoServices::getById($data['proceso_id']);
            $proceso->dependencia_id = $data['dependencia_id'];
            $proceso->abogado_id = null;
            $proceso->save();

            DB::commit();

            // Enviar notificación al abogado de la dependencia a la que se redirige el proceso
            $datanot = [
                'title' => 'Redirección de Proceso',
                'body' => 'Han redireccionado el proceso No.: ' . $proceso->numeroproceso . ' a su dependencia.',
                'url' => route('procesos'),
                'dependencia_id' => $data['dependencia_id']
            ];

            $resp = Globals::redireccionProcesoNotificacion($datanot);

            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id)
    {
        return Redireccion::find($id);
    }

    public static function all()
    {
        return Redireccion::all();
    }

    public static function first()
    {
        return Redireccion::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Redireccion::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Redireccion::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }
}

<?php

namespace App\Services;

use App\Models\Respuestasolicitud;
use Illuminate\Support\Facades\DB;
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
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Respuestasolicitud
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
}

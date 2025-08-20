<?php

namespace App\Services;

use App\Models\Tiposolicitud;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class TiposolicitudServices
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

            $registro = Tiposolicitud::updateOrCreate(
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

    public static function getById(int $id)
    {
        return Tiposolicitud::find($id);
    }

    public static function all()
    {
        return Tiposolicitud::all();
    }

    public static function first()
    {
        return Tiposolicitud::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Tiposolicitud::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Tiposolicitud::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombreTipoSolicitud', 'like', '%' . $search . '%')
            ->orWhere('descripcionTipoSolicitud', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Tiposolicitud::select('id', 'nombreTipoSolicitud as name')->get();
    }
}

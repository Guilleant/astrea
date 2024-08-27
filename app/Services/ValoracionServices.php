<?php

namespace App\Services;

use App\Models\Valoracion;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class ValoracionServices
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

            $registro = Valoracion::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Valoracion
    {
        return Valoracion::find($id);
    }

    public static function all()
    {
        return Valoracion::all();
    }

    public static function first()
    {
        return Valoracion::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Valoracion::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Valoracion::orderBy($sortBy['column'], $sortBy['direction'])
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allHabitacion($id)
    {
        return Valoracion::where('habitacion_id', $id)
            ->with('tipovaloracion')
            ->get();
    }
}

<?php

namespace App\Services;

use App\Models\Caracteristicasinmueblehabitacion;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class CaracteristicasinmueblehabitacionServices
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

            $registro = Caracteristicasinmueblehabitacion::updateOrCreate(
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

    public static function getById(int $id): Caracteristicasinmueblehabitacion
    {
        return Caracteristicasinmueblehabitacion::find($id);
    }

    public static function all()
    {
        return Caracteristicasinmueblehabitacion::all();
    }

    public static function first()
    {
        return Caracteristicasinmueblehabitacion::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Caracteristicasinmueblehabitacion::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Caracteristicasinmueblehabitacion::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allHabitacion($id)
    {
        return Caracteristicasinmueblehabitacion::where('habitacion_id', $id)
            ->with('caracteristica')
            ->get();
    }
}

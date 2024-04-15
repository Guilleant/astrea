<?php

namespace App\Services;

use App\Models\Servicio;
use Illuminate\Support\Facades\DB;

class ServicioServices
{
    // use WithPagination;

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

            $registro = Servicio::updateOrCreate(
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

    public static function getById(int $id): Servicio
    {
        return Servicio::find($id);
    }

    public static function all()
    {
        return Servicio::all();
    }

    public static function first()
    {
        return Servicio::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Servicio::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 3)
    {
        // $query = Servicio::query();

        // foreach ($sortBy as $criteria) {
        //     $query->orderBy($criteria['column'], $criteria['direction']);
        // }

        return Servicio::orderBy($sortBy['column'], $sortBy['direction'])
            // return $query
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }
}

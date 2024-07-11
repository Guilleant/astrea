<?php

namespace App\Services;

use App\Models\Tipomovilidad;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class TipomovilidadServices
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

            $registro = Tipomovilidad::updateOrCreate(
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

    public static function getById(int $id): Tipomovilidad
    {
        return Tipomovilidad::find($id);
    }

    public static function all()
    {
        return Tipomovilidad::all();
    }

    public static function first()
    {
        return Tipomovilidad::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Tipomovilidad::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }

    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Tipomovilidad::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

}

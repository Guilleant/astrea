<?php

namespace App\Services;

use App\Models\Entidad;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class EntidadServices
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

            $registro = Entidad::updateOrCreate(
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

    public static function getById(int $id): Entidad
    {
        return Entidad::find($id);
    }

    public static function all()
    {
        return Entidad::all();
    }

    public static function first()
    {
        return Entidad::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Entidad::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Entidad::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Entidad::select('id', 'nombre as name')->get();
    }
}

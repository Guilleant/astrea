<?php

namespace App\Services;

use App\Models\Tipoidentificacion;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class TipoidentificacionServices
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
            $registro = Tipoidentificacion::updateOrCreate(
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

    public static function getById(int $id): Tipoidentificacion
    {
        return Tipoidentificacion::find($id);
    }

    public static function all()
    {
        return Tipoidentificacion::all();
    }

    public static function first()
    {
        return Tipoidentificacion::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Tipoidentificacion::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Tipoidentificacion::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombreTipoIdentificacion', 'like', '%' . $search . '%')
            ->orWhere('abreviaturaTipoIdentificacion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Tipoidentificacion::select('id', 'nombreTipoIdentificacion as name')->get();
    }
}

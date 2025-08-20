<?php

namespace App\Services;

use App\Models\Vigencia;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class VigenciaServices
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

            $registro = Vigencia::updateOrCreate(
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

    public static function getById(int $id): Vigencia
    {
        return Vigencia::find($id);
    }

    public static function all()
    {
        return Vigencia::all();
    }

    public static function first()
    {
        return Vigencia::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Vigencia::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Vigencia::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Vigencia::select('id', 'nombre as name')->get();
    }
}

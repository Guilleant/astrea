<?php

namespace App\Services;

use App\Models\Ficha;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class FichaServices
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

            $registro = Ficha::updateOrCreate(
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

    public static function getById(int $id): Ficha
    {
        return Ficha::find($id);
    }

    public static function all()
    {
        return Ficha::all();
    }

    public static function first()
    {
        return Ficha::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Ficha::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Ficha::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombreFicha', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Ficha::select('id', 'nombreFicha as name')->get();
    }
}

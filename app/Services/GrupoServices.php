<?php

namespace App\Services;

use App\Models\Grupo;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class GrupoServices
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

            $registro = Grupo::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            dd($th->getMessage());
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Grupo
    {
        return Grupo::find($id);
    }

    public static function all()
    {
        return Grupo::all();
    }

    public static function first()
    {
        return Grupo::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Grupo::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }

    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Grupo::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

}

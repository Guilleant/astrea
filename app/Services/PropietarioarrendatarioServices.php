<?php

namespace App\Services;

use App\Models\Propietarioarrendatario;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class PropietarioarrendatarioServices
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

            $registro = Propietarioarrendatario::updateOrCreate(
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

    public static function getById(int $id): Propietarioarrendatario
    {
        return Propietarioarrendatario::find($id);
    }

    public static function all()
    {
        return Propietarioarrendatario::all();
    }

    public static function first()
    {
        return Propietarioarrendatario::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Propietarioarrendatario::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }

    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Propietarioarrendatario::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

}

<?php

namespace App\Services;

use App\Models\Cuentapropietario;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class CuentapropietarioServices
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

            $registro = Cuentapropietario::updateOrCreate(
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

    public static function getById(int $id): Cuentapropietario
    {
        return Cuentapropietario::find($id);
    }

    public static function all()
    {
        return Cuentapropietario::all();
    }

    public static function first()
    {
        return Cuentapropietario::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Cuentapropietario::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        $cuentasPropietario = Cuentapropietario::query()->with('propietarioarrendatario', 'banco');
        dd($cuentasPropietario);
        // orderBy($sortBy['column'], $sortBy['direction'])
        // ->where('propietarioarrendatario_id', 'like', '%' . $search . '%')
        // ->orWhere('banco_id', 'like', '%' . $search . '%')
        // ->paginate($numItems);
    }
}

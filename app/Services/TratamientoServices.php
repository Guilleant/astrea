<?php

namespace App\Services;

use App\Models\Tratamiento;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class TratamientoServices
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

            $registro = Tratamiento::updateOrCreate(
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

    public static function getById(int $id): Tratamiento
    {
        return Tratamiento::find($id);
    }

    public static function all()
    {
        return Tratamiento::all();
    }

    public static function first()
    {
        return Tratamiento::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Tratamiento::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Tratamiento::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombreTto', 'like', '%' . $search . '%')
            // ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Tratamiento::select('id', 'nombreTto as name')->get();
    }
}

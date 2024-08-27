<?php

namespace App\Services;

use App\Models\Caracteristica;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class CaracteristicaServices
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

            $registro = Caracteristica::updateOrCreate(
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

    public static function getById(int $id): Caracteristica
    {
        return Caracteristica::find($id);
    }

    public static function all()
    {
        return Caracteristica::all();
    }

    public static function first()
    {
        return Caracteristica::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Caracteristica::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Caracteristica::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allNoHabitacion($valors)
    {
        $yatiene = $valors->pluck('caracteristica_id')->toArray();

        return Caracteristica::whereNotIn('id', $yatiene)->get();
    }
}

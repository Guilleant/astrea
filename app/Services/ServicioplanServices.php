<?php

namespace App\Services;

use App\Models\Servicioplan;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class ServicioplanServices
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

            $registro = Servicioplan::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Servicioplan
    {
        return Servicioplan::find($id);
    }

    public static function all()
    {
        return Servicioplan::all();
    }

    public static function first()
    {
        return Servicioplan::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Servicioplan::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Servicioplan::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allPlan($id)
    {
        return Servicioplan::where('plan_id', $id)->get();
    }
}

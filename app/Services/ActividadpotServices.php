<?php

namespace App\Services;

use App\Models\Actividadpot;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class ActividadpotServices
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

            $registro = Actividadpot::updateOrCreate(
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

    public static function getById(int $id): Actividadpot
    {
        return Actividadpot::find($id);
    }

    public static function all()
    {
        return Actividadpot::all();
    }

    public static function first()
    {
        return Actividadpot::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Actividadpot::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Actividadpot::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('articulo', 'like', '%' . $search . '%')
            ->orWhere('tituloarticulo', 'like', '%' . $search . '%')
            ->orWhere('nronorma', 'like', '%' . $search . '%')
            ->orWhere('titulonorma', 'like', '%' . $search . '%')
            ->orWhere('descripcionnorma', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Actividadpot::select('id', 'descripcionNorma as name')->get();
    }
}

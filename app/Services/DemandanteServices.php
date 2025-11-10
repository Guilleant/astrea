<?php

namespace App\Services;

use App\Models\Demandante;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class DemandanteServices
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

            $registro = Demandante::updateOrCreate(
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

    public static function getById(int $id): Demandante
    {
        return Demandante::find($id);
    }

    public static function all()
    {
        return Demandante::all();
    }

    public static function first()
    {
        return Demandante::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Demandante::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Demandante::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('numeroidentificacion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function getByNroIdentificacion($id)
    {
        return Demandante::where('numeroidentificacion', $id)->get()->first();
    }
}

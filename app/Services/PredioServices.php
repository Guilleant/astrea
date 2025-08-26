<?php

namespace App\Services;

use App\Models\Predio;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class PredioServices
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

            $registro = Predio::updateOrCreate(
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

    public static function getById(int $id): Predio
    {
        return Predio::find($id);
    }

    public static function all()
    {
        return Predio::all();
    }

    public static function first()
    {
        return Predio::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Predio::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Predio::with([
            'destino'
        ])
            ->where(function ($query) use ($search) {
                $query->where('ref_larga', 'like', '%' . $search . '%')
                    ->orWhere('ref_corta', 'like', '%' . $search . '%')
                    ->orWhere('matricula', 'like', '%' . $search . '%')
                    ->orWhere('direccion', 'like', '%' . $search . '%');
            })
            ->orderBy($sortBy['column'], $sortBy['direction'])
            ->paginate($numItems);
    }

    public static function getByReferenciaCatastral($referenciaCatastral)
    {
        return Predio::select(
            'id',
            DB::raw("CONCAT_WS(' ', ref_larga, ref_corta, matricula, direccion) as name")
        )
            ->where('ref_corta', 'like', '%' . $referenciaCatastral . '%')
            ->orWhere('ref_larga', 'like', '%' . $referenciaCatastral . '%')
            ->orWhere('matricula', 'like', '%' . $referenciaCatastral . '%')
            ->orWhere('direccion', 'like', '%' . $referenciaCatastral . '%')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                ];
            })
            ->toArray();
    }
}

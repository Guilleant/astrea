<?php

namespace App\Services;

use App\Models\Valor;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class ValorServices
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

            $registro = Valor::updateOrCreate(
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

    public static function getById(int $id): Valor
    {
        return Valor::find($id);
    }

    public static function all()
    {
        return Valor::all();
    }

    public static function first()
    {
        return Valor::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Valor::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Valor::with(['tipovalor'])
            ->orderBy($sortBy['column'], $sortBy['direction'])
            ->where('valor', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselectByTipo($tipovalor)
    {
        return Valor::whereHas('tipovalor', function ($query) use ($tipovalor) {
            $query->where('nombre', 'like', $tipovalor);
        })->select('id', 'valor as name')
            ->get();
    }
}

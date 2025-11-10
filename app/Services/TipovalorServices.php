<?php

namespace App\Services;

use App\Models\Tipovalor;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class TipovalorServices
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

            $registro = Tipovalor::updateOrCreate(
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

    public static function getById(int $id): Tipovalor
    {
        return Tipovalor::find($id);
    }

    public static function all()
    {
        return Tipovalor::all();
    }

    public static function first()
    {
        return Tipovalor::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Tipovalor::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Tipovalor::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Tipovalor::select('id', 'nombre as name')->get();
    }
}

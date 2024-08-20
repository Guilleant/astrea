<?php

namespace App\Services;

use App\Models\Banco;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class BancoServices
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

            $registro = Banco::updateOrCreate(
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

    public static function getById(int $id): Banco
    {
        return Banco::find($id);
    }

    public static function all()
    {
        return Banco::all();
    }

    public static function first()
    {
        return Banco::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Banco::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Banco::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }
}

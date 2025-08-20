<?php

namespace App\Services;

use App\Models\Destino;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class DestinoServices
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

            $registro = Destino::updateOrCreate(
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

    public static function getById(int $id): Destino
    {
        return Destino::find($id);
    }

    public static function all()
    {
        return Destino::all();
    }

    public static function first()
    {
        return Destino::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Destino::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Destino::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombreDestino', 'like', '%' . $search . '%')
            ->orWhere('letraDestino', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Destino::select('id', 'nombreDestino as name')->get();
    }
}

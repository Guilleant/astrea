<?php

namespace App\Services;

use App\Models\Contrato;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class ContratoServices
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

            $registro = Contrato::updateOrCreate(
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

    public static function getById(int $id): Contrato
    {
        return Contrato::find($id);
    }

    public static function all()
    {
        return Contrato::all();
    }

    public static function first()
    {
        return Contrato::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Contrato::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }

    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Contrato::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombredocumento', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

}

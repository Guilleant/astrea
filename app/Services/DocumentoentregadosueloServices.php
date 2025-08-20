<?php

namespace App\Services;

use App\Models\Documentoentregadosuelo;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class DocumentoentregadosueloServices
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

            $registro = Documentoentregadosuelo::updateOrCreate(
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

    public static function getById(int $id): Documentoentregadosuelo
    {
        return Documentoentregadosuelo::find($id);
    }

    public static function all()
    {
        return Documentoentregadosuelo::all();
    }

    public static function first()
    {
        return Documentoentregadosuelo::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Documentoentregadosuelo::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }

    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Documentoentregadosuelo::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

}

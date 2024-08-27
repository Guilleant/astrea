<?php

namespace App\Services;

use App\Models\contrato;
use App\Models\Documentocontrato;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class DocumentocontratoServices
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

            $registro = Documentocontrato::updateOrCreate(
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

    public static function getById(int $id): Documentocontrato
    {
        return Documentocontrato::find($id);
    }

    public static function all()
    {
        return Documentocontrato::all();
    }

    public static function first()
    {
        return Documentocontrato::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Documentocontrato::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Documentocontrato::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allDocumentos($id)
    {
        return Documentocontrato::where('contrato_id', $id)
            ->with('documento')
            ->get();
    }
}

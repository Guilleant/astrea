<?php

namespace App\Services;

use App\Models\Solicitante;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class SolicitanteServices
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

            $registro = Solicitante::updateOrCreate(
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

    public static function getById($id)
    {
        return Solicitante::find($id);
    }

    public static function all()
    {
        return Solicitante::all();
    }

    public static function first()
    {
        return Solicitante::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Solicitante::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Solicitante::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombreSolicitante', 'like', '%' . $search . '%')
            ->orWhere('nroIdentificacion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function getByNroIdentificacion($id)
    {
        return Solicitante::where('nroIdentificacion', $id)->get()->first();
    }
}

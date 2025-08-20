<?php

namespace App\Services;

use App\Models\Certsuelofirma;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class CertsuelofirmaServices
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

            $registro = Certsuelofirma::updateOrCreate(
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

    public static function getById(int $id): Certsuelofirma
    {
        return Certsuelofirma::find($id);
    }

    public static function all()
    {
        return Certsuelofirma::all();
    }

    public static function first()
    {
        return Certsuelofirma::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Certsuelofirma::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Certsuelofirma::orderBy($sortBy['column'], $sortBy['direction'])
            ->whereHas('tipoSolicitud', function ($query) use ($search) {
                $query->where('nombreTipoSolicitud', 'like', '%' . $search . '%');
            })
            ->orWhereHas('firmaAutorizada', function ($query) use ($search) {
                $query->where('nombreFirma', 'like', '%' . $search . '%');
            })
            ->paginate($numItems);
    }
}

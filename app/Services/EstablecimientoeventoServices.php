<?php

namespace App\Services;

use App\Models\Establecimientoevento;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class EstablecimientoeventoServices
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

            $registro = Establecimientoevento::updateOrCreate(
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
        return Establecimientoevento::find($id);
    }

    public static function all()
    {
        return Establecimientoevento::all();
    }

    public static function first()
    {
        return Establecimientoevento::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Establecimientoevento::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Establecimientoevento::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombreRepresentante', 'like', '%' . $search . '%')
            ->orWhere('razonSocial_Evento', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Establecimientoevento::select('id', 'razonSocial_Evento as name')->get();
    }
}

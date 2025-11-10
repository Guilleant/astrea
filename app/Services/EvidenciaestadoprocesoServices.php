<?php

namespace App\Services;

use App\Models\Evidenciaestadoproceso;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class EvidenciaestadoprocesoServices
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

            $registro = Evidenciaestadoproceso::updateOrCreate(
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

    public static function getById(int $id): Evidenciaestadoproceso
    {
        return Evidenciaestadoproceso::find($id);
    }

    public static function all($ticketId = null)
    {
        if (!$ticketId) {
            return Evidenciaestadoproceso::all();
        }

        return Evidenciaestadoproceso::where('estadoproceso_id', $ticketId)->get();
    }

    public static function first()
    {
        return Evidenciaestadoproceso::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Evidenciaestadoproceso::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Evidenciaestadoproceso::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }
}

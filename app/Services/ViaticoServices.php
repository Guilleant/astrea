<?php

namespace App\Services;

use App\Models\Viatico;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class ViaticoServices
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

            $registro = Viatico::updateOrCreate(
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

    public static function getById(int $id): Viatico
    {
        return Viatico::find($id);
    }

    public static function all()
    {
        return Viatico::all();
    }

    public static function first()
    {
        return Viatico::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Viatico::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Viatico::orderBy($sortBy['column'], $sortBy['direction'])
            ->join('tickets', 'viaticos.ticket_id', '=', 'tickets.id')
            ->join('agentes', 'viaticos.agente_id', '=', 'agentes.id')
            ->select('tickets.id as id_ticket', 'agentes.id as id_agente', 'viaticos.descripcion', 'viaticos.monto')
            ->where(function ($query) use ($search) {
                $query->where('tickets.id', 'like', '%' . $search . '%')
                    ->orWhere('agentes.id', 'like', '%' . $search . '%')
                    ->orWhere('viaticos.descripcion', 'like', '%' . $search . '%')
                    ->orWhere('viaticos.monto', 'like', '%' . $search . '%');
            })
            ->paginate($numItems);
    }
}

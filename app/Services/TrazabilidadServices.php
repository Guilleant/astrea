<?php

namespace App\Services;

use App\Models\Trazabilidad;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class TrazabilidadServices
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

            $registro = Trazabilidad::updateOrCreate(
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

    public static function getById(int $id): Trazabilidad
    {
        return Trazabilidad::find($id);
    }

    public static function all()
    {
        return Trazabilidad::all();
    }

    public static function first()
    {
        return Trazabilidad::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Trazabilidad::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Trazabilidad::orderBy($sortBy['column'], $sortBy['direction'])
            ->join('tickets', 'trazabilidads.ticket_id', '=', 'tickets.id')
            ->join('agentes', 'trazabilidads.agente_id', '=', 'agentes.id')
            ->select('tickets.id as id_ticket', 'agentes.id as id_agente', 'trazabilidads.comentario')
            ->where(function ($query) use ($search) {
                $query->where('tickets.id', 'like', '%' . $search . '%')
                    ->orWhere('agentes.id', 'like', '%' . $search . '%')
                    ->orWhere('trazabilidads.comentario', 'like', '%' . $search . '%');
            })
            ->paginate($numItems);
    }
}

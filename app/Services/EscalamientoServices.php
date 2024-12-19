<?php

namespace App\Services;

use App\Models\Escalamiento;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class EscalamientoServices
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

            $registro = Escalamiento::updateOrCreate(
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

    public static function getById(int $id): Escalamiento
    {
        return Escalamiento::find($id);
    }

    public static function all()
    {
        return Escalamiento::all();
    }

    public static function first()
    {
        return Escalamiento::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Escalamiento::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Escalamiento::orderBy($sortBy['column'], $sortBy['direction'])
            ->join('tickets', 'escalamientos.ticket_id', '=', 'tickets.id')
            ->join('agentes as agente_anterior', 'escalamientos.agente_anterior_id', '=', 'agente_anterior.id')
            ->join('agentes as agente_actual', 'escalamientos.agente_actual_id', '=', 'agente_actual.id')
            ->select('tickets.id as id_ticket', 'agente_anterior.id as id_agente_anterior', 'agente_actual.id as id_agente_actual', 'escalamientos.motivoescalamiento')
            ->where(function ($query) use ($search) {
                $query->where('tickets.id', 'like', '%' . $search . '%')
                    ->orWhere('agente_anterior.id', 'like', '%' . $search . '%')
                    ->orWhere('agente_actual.id', 'like', '%' . $search . '%')
                    ->orWhere('escalamientos.motivoescalamiento', 'like', '%' . $search . '%');
            })
            ->paginate($numItems);
    }
}

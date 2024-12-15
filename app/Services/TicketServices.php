<?php

namespace App\Services;

use App\Models\Agente;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class TicketServices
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

            $registro = Ticket::updateOrCreate(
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

    public static function getById(int $id): Ticket
    {
        return Ticket::find($id);
    }

    public static function all()
    {
        return Ticket::all();
    }

    public static function first()
    {
        return Ticket::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Ticket::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        //return Ticket::orderBy($sortBy['column'], $sortBy['direction'])
        //  ->where('consecutivo', 'like', '%' . $search . '%')
        //->orWhere('descripcion', 'like', '%' . $search . '%')
        //->paginate($numItems);


        return Ticket::orderBy($sortBy['column'], $sortBy['direction'])
            ->join('user_empresas', 'tickets.user_empresa_id', '=', 'user_empresas.id')
            ->join('categorias', 'tickets.categoria_id', '=', 'categorias.id')
            ->join('agentes', 'tickets.agente_id', '=', 'agentes.id')
            ->select('tickets.id', 'tickets.consecutivo', 'tickets.descripcion', 'tickets.estado',  'user_empresas.id as id_user_empresas', 'categorias.nombre as nombre_categoria', 'agentes.id as id_agentes')
            ->where(function ($query) use ($search) {
                $query->where('tickets.consecutivo', 'like', '%' . $search . '%')
                    ->orWhere('tickets.descripcion', 'like', '%' . $search . '%')
                    ->orWhere('user_empresas.id', 'like', '%' . $search . '%')
                    ->orWhere('categorias.nombre', 'like', '%' . $search . '%')
                    ->orWhere('agentes.id', 'like', '%' . $search . '%');
            })
            ->paginate($numItems);
    }

    public static function allticketsid()
    {
        return Ticket::select('id', DB::raw("id as name"));
    }

    public static function allviticketsid()
    {
        return Ticket::select('id', DB::raw("id as name"));
    }

    public static function allesticketsid()
    {
        return Ticket::select('id', DB::raw("id as name"));
    }
    
}

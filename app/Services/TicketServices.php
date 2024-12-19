<?php

namespace App\Services;

use App\Models\Agente;
use App\Models\Categoria;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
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

            if ($data['file']) {
                $paths = [];
                foreach ($data['file'] as $key => $item) {
                    $path = $item->storeAs('tickets', uniqid() . '.' . $item->extension(), 'public');
                    $paths[] = $path;
                }

                foreach ($paths as $path) {
                    $data = [
                        'id' => null,
                        'ruta' => $path,
                        'ticket_id' => $registro->id,
                        'extension' => $item->extension(),
                    ];

                    $resp = EvidenciaTicketServices::upsert($data);
                }
            }

            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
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
        if (Auth::user()->hasRole('Super')) {
            return Ticket::orderBy($sortBy['column'], $sortBy['direction'])
                ->where('consecutivo', 'like', '%' . $search . '%')
                ->orWhere('descripcion', 'like', '%' . $search . '%')
                ->paginate($numItems);
        } elseif (Auth::user()->hasRole('Administrador')) {
            //Obteher la empresa del usuario autenticado
            $euIds = User::find(Auth::user()->id)->userEmpresa->pluck('empresa_id')->toArray();

            return Ticket::orderBy($sortBy['column'], $sortBy['direction'])
                ->join('user_empresas', 'user_empresas.id', 'tickets.user_empresa_id')
                ->join('empresas', 'empresas.id', 'user_empresas.empresa_id')
                ->whereIn('empresas.id', $euIds)
                ->where(function ($query) use ($search) {
                    $query->where('tickets.consecutivo', 'like', '%' . $search . '%')
                        ->orWhere('tickets.descripcion', 'like', '%' . $search . '%');;
                })
                ->select('tickets.*')
                ->paginate($numItems);
        }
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

    public static function consecutivo($catId)
    {
        $consec = Categoria::leftJoin('tickets', 'categorias.id', '=', 'tickets.categoria_id')
            ->where('categorias.id', $catId)
            ->groupBy('categorias.nombre')
            ->select(DB::raw('CONCAT( categorias.nombre, LPAD(cast(RIGHT(ifnull(MAX( tickets.consecutivo ), "000000"), 5) AS UNSIGNED) + 1, 5, "0") ) consecutivo_t'))
            ->pluck('consecutivo_t')->toArray();

        return $consec[0];
    }
}

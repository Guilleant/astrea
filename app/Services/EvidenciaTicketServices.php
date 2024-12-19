<?php

namespace App\Services;

use App\Models\EvidenciaTicket;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class EvidenciaTicketServices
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

            $registro = EvidenciaTicket::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): EvidenciaTicket
    {
        return EvidenciaTicket::find($id);
    }

    public static function all($ticketId = null)
    {
        if (!$ticketId) {
            return EvidenciaTicket::all();
        }

        return EvidenciaTicket::where('ticket_id', $ticketId)->get();
    }

    public static function first()
    {
        return EvidenciaTicket::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            EvidenciaTicket::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return EvidenciaTicket::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }
}

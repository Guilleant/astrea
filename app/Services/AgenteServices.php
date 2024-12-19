<?php

namespace App\Services;

use App\Models\Agente;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class AgenteServices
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

            $registro = Agente::updateOrCreate(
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

    public static function getById(int $id): Agente
    {
        return Agente::find($id);
    }

    public static function all()
    {
        return Agente::all();
    }

    public static function first()
    {
        return Agente::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Agente::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Agente::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('id', 'like', '%' . $search . '%')
            ->orwhere('telefono', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allIdsAgentes()
    {
        return Agente::select('id', DB::raw("id as name"))->get();
    }

    public static function allagenteid()
    {
        return Agente::select('id', DB::raw('id AS name'));
    }

    public static function allviagenteid()
    {
        return Agente::select('id', DB::raw('id AS name'));
    }

    public static function allesagentean()
    {
        return Agente::select('id', DB::raw('id AS name'));
    }

    public static function allesagenteac()
    {
        return Agente::select('id', DB::raw('id AS name'));
    }

    public static function userAgente($uid,)
    {
        return Agente::where('user_id', $uid)
            ->first();
    }
}

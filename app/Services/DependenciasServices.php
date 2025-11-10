<?php

namespace App\Services;

use App\Models\Dependencia;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class DependenciasServices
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

            $registro = Dependencia::updateOrCreate(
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

    public static function getById(int $id): Dependencia
    {
        return Dependencia::find($id);
    }

    public static function all()
    {
        return Dependencia::all();
    }

    public static function first()
    {
        return Dependencia::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Dependencia::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Dependencia::with(['entidad', 'user'])
            ->join('users', 'dependencias.user_id', '=', 'users.id')
            ->join('entidads', 'dependencias.entidad_id', '=', 'entidads.id')
            ->orderBy('users.name', $sortBy['direction'])
            ->whereHas('entidad', function ($query) use ($search) {
                $query->where('nombre', 'like', '%' . $search . '%');
            })
            ->whereHas('user', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->select('dependencias.*')
            ->paginate($numItems);
    }

    public static function allselect($deps = [])
    {
        return Dependencia::join('users', 'dependencias.user_id', '=', 'users.id')
            ->select('dependencias.id', 'users.name as name')
            ->whereNotIn('dependencias.id', $deps)
            ->get();
    }

    public static function getByUserId(int $id)
    {
        return Dependencia::where('user_id', $id);
    }
}

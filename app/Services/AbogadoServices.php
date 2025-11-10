<?php

namespace App\Services;

use App\Models\Abogado;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class AbogadoServices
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
            // Buscar por user_id o numeroidentificacion (ambos deben ser únicos)
            $registro = Abogado::withTrashed()
                ->where(function ($query) use ($data) {
                    $query->where('user_id', $data['user_id'])
                        ->orWhere('numeroidentificacion', $data['numeroidentificacion']);
                })
                ->first();

            if ($registro) {
                if ($registro->trashed()) {
                    $registro->restore();
                    $registro->deleted_at = null;
                }
                $registro->fill($data);
                $registro->save();
            } else {
                $registro = Abogado::create($data);
            }
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Abogado
    {
        return Abogado::find($id);
    }

    public static function all()
    {
        return Abogado::all();
    }

    public static function first()
    {
        return Abogado::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Abogado::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Abogado::with(['dependencia', 'user', 'tipodocumento'])
            ->orderBy($sortBy['column'], $sortBy['direction'])
            // ->where('nombre', 'like', '%' . $search . '%')
            // ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Abogado::join('users', 'user_id', '=', 'users.id')
            ->select('abogados.id', 'users.name as name')->get();
    }

    public static function allselectbydependencia($dependencia_id)
    {
        return Abogado::join('users', 'user_id', '=', 'users.id')
            ->where('dependencia_id', $dependencia_id)
            ->select('abogados.id', 'users.name as name')->get();
    }

    public static function getByUserId(int $id)
    {
        return Abogado::where('user_id', $id);
    }
}

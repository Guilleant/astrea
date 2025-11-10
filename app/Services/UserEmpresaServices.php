<?php

namespace App\Services;

use App\Models\Empresa;
use App\Models\Ticket;
use App\Models\User;
use App\Models\UserEmpresa;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class UserEmpresaServices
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
        dd($data);
        DB::beginTransaction();
        try {
            // Verifica que el user_id sea válido
            $user = User::find($data['user_id']);
            if (!$user) {
                throw new \Exception('El ID del usuario no existe.');
            }

            // Crea o actualiza el registro
            $registro = UserEmpresa::updateOrCreate(
                ['id' => $data['id'] ?? null], // Usa null si no existe
                [
                    'empresa_id' => $data['empresa_id'],
                    'telefono' => $data['telefono'],
                    'user_id' => $data['user_id'], // Asegúrate de que este ID sea correcto
                ]
            );

            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): UserEmpresa
    {
        return UserEmpresa::find($id);
    }

    public static function all()
    {
        return UserEmpresa::all();
    }

    public static function first()
    {
        return UserEmpresa::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            UserEmpresa::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return UserEmpresa::orderBy($sortBy['column'], $sortBy['direction'])
            ->join('users', 'user_empresas.user_id', '=', 'users.id')
            ->join('empresas', 'user_empresas.empresa_id', '=', 'empresas.id')
            ->select('user_empresas.id', 'empresas.nombre', 'users.name', 'user_empresas.telefono')
            ->where(function ($query) use ($search) {
                $query->where('empresas.nombre', 'like', '%' . $search . '%')
                    ->orWhere('users.name', 'like', '%' . $search . '%')
                    ->orWhere('user_empresas.telefono', 'like', '%' . $search . '%');
            })
            ->paginate($numItems);
    }

    public static function allIdsUserEmpresa()
    {
        return UserEmpresa::select('id', DB::raw("id as name"))->get();
    }

    public static function userEmpresa($uid, $eid)
    {
        if ($uid) {
            return UserEmpresa::where('user_id', $uid)
                ->where('empresa_id', $eid)
                ->first();
        }

        return UserEmpresa::where('user_empresas.empresa_id', $eid)
            ->join('users', 'users.id', '=', 'user_empresas.user_id')
            ->select('user_empresas.id', 'users.name');
    }
}

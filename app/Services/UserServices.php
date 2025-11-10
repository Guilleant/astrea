<?php

namespace App\Services;

use App\Livewire\Forms\UserEmpresaForm;
use App\Models\Agente;
use App\Models\User;
use App\Models\UserEmpresa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class UserServices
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

            $registro = User::updateOrCreate(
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

    public static function getById(int $id) //: User
    {
        return User::find($id);
    }

    public static function all()
    {
        return User::all();
    }

    public static function first()
    {
        return User::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            User::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            if (stripos($th->getMessage(), 'constraint')) {
                return response()->json(['message' => 'Tiene registros relacionados. Consulte con el administrador'], 500);
            }

            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        if (Auth::user()->hasRole('Super')) {
            return User::orderBy($sortBy['column'], $sortBy['direction'])
                ->where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%')
                ->paginate($numItems);
        } elseif (Auth::user()->hasRole('Administrador') && Auth::user()->space === 'Externo') {
            //Obteher la empresa del usuario autenticado
            $euIds = User::find(Auth::user()->id)->userEmpresa->pluck('empresa_id')->toArray();

            return User::orderBy($sortBy['column'], $sortBy['direction'])
                ->join('user_empresas', 'users.id', '=', 'user_empresas.user_id')
                ->whereIn('user_empresas.empresa_id', $euIds)
                ->where(function ($query) use ($search) {
                    $query->where('users.name', 'like', '%' . $search . '%')
                        ->orWhere('users.email', 'like', '%' . $search . '%');;
                })
                ->paginate($numItems);
        }
    }

    public static function getRolesUser($id) {}


    public static function allUsuarioNoEmpresas()
    {
        $usuarios = UserEmpresa::pluck('user_id')->filter(function ($item) {
            return $item != null;
        })->toArray();

        return User::select('id', 'name')
            ->whereNotIn('id', $usuarios);
    }

    public static function createUserData($data)
    {
        DB::beginTransaction();
        try {
            if ($data['tipoData'] === 'Interno') {
                $u = Agente::withTrashed()
                    ->where('user_id', $data['user_id'])
                    ->first();

                $agenteData = [
                    'user_id' => $data['user_id'],
                    'telefono' => $data['telefono'],
                    'deleted_at' => $data['delete_at'],
                ];

                if ($u) {
                    if ($u->trashed()) {
                        $u->restore();
                    }

                    $u->update($agenteData);
                } else {
                    $registro = Agente::create(
                        $data
                    );
                }
            } else {
                $u = UserEmpresa::withTrashed()
                    ->where('user_id', $data['user_id'])
                    ->where('empresa_id', $data['empresa_id'])
                    ->first();

                $userEmpresaData = [
                    'empresa_id' => $data['empresa_id'],
                    'user_id' => $data['user_id'],
                    'telefono' => $data['telefono'],
                    'deleted_at' => $data['delete_at'],
                ];

                if ($u) {
                    if ($u->trashed()) {
                        $u->restore();
                    }

                    $u->update($userEmpresaData);
                } else {
                    $registro = UserEmpresa::create(
                        $data
                    );
                }
            }
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function allselect($tipo = null)
    {
        $roles = [];
        if ($tipo == 1) { //Rol de Dependencia
            $roles = ['Dependencia'];
        } elseif ($tipo == 2) { //Rol de Abogado
            $roles = ['Abogado'];
        }

        // Se obtienen los id de los usuarios que tienen el/los rol/roles especificado(s)
        $users = User::role($roles)->get()->pluck('id')->toArray();
        return User::select('id', 'name')
            ->whereIn('id', $users)
            ->get();
    }
}

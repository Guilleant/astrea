<?php

namespace App\Services;

use App\Livewire\Forms\UserEmpresaForm;
use App\Models\User;
use App\Models\UserEmpresa;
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
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): User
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
                return response()->json(['message' => 'Tiene registros relacionados'], 500);
            }

            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return User::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('name', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->paginate($numItems);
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
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class RoleServices
{
    // use WithPagination;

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

            $registro = Role::updateOrCreate(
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

    public static function getById(int $id): Role
    {
        return Role::find($id);
    }

    public static function all()
    {
        return Role::all();
    }

    public static function first()
    {
        return Role::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Role::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Role::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('name', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function getRolesLeft($rolesuser)
    {
        return Role::whereNotIn('id', isset($rolesuser) ? $rolesuser->pluck('id')->toArray() : [])->get();
    }
}

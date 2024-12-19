<?php

namespace App\Services;

use App\Models\Empresa;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class EmpresaServices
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

            $registro = Empresa::updateOrCreate(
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

    public static function getById(int $id) //: Empresa
    {
        return Empresa::find($id);
    }

    public static function all()
    {
        return Empresa::all();
    }

    public static function first()
    {
        return Empresa::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Empresa::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        // return Empresa::orderBy($sortBy['column'], $sortBy['direction'])
        //     ->where('nombre', 'like', '%' . $search . '%')
        //     ->orWhere('direccion', 'like', '%' . $search . '%')
        //     ->orWhere('telefono', 'like', '%' . $search . '%')
        //     ->paginate($numItems);

        return Empresa::orderBy($sortBy['column'], $sortBy['direction'])
            ->join('regiondepartamentomunicipios', 'empresas.ciudad_id', '=', 'regiondepartamentomunicipios.id')
            ->select('empresas.id', 'empresas.nombre', 'empresas.direccion', 'empresas.telefono', 'regiondepartamentomunicipios.nombre_municipio as municipio_nombre')
            ->where(function ($query) use ($search) {
                $query->where('empresas.nombre', 'like', '%' . $search . '%')
                    ->orWhere('empresas.direccion', 'like', '%' . $search . '%')
                    ->orWhere('empresas.telefono', 'like', '%' . $search . '%')
                    ->orWhere('regiondepartamentomunicipios.nombre_municipio', 'like', '%' . $search . '%');
            })
            ->paginate($numItems);
    }

    public static function allEmpresas()
    {
        if (Auth::user()->hasRole('Super')) {
            return Empresa::select('id', DB::raw('nombre AS name'));
        } else {
            //Obteher la empresa del usuario autenticado
            $euIds = User::find(Auth::user()->id)->userEmpresa->pluck('empresa_id')->toArray();

            return Empresa::select('id', DB::raw('nombre AS name'))
                ->whereIn('id', $euIds);
        }
    }
}

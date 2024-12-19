<?php

namespace App\Services;

use App\Models\CategoriaAgente;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class CategoriaAgenteServices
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

            $registro = CategoriaAgente::updateOrCreate(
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

    public static function getById(int $id): CategoriaAgente
    {
        return CategoriaAgente::find($id);
    }

    public static function all()
    {
        return CategoriaAgente::all();
    }

    public static function first()
    {
        return CategoriaAgente::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            CategoriaAgente::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return CategoriaAgente::orderBy($sortBy['column'], $sortBy['direction'])
            ->join('categorias', 'categoria_agentes.categoria_id', '=', 'categorias.id')
            ->join('agentes', 'categoria_agentes.agente_id', '=', 'agentes.id')
            ->select('categoria_agentes.id', 'categorias.nombre as id_categoria', 'agentes.id as id_agente')
            ->where(function ($query) use ($search) {
                $query->where('categorias.id', 'like', '%' . $search . '%')
                    ->orWhere('agentes.id', 'like', '%' . $search . '%');;
            })
            ->paginate($numItems);
    }
}

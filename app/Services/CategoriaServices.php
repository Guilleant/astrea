<?php

namespace App\Services;

use App\Models\Categoria;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class CategoriaServices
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

            $registro = Categoria::updateOrCreate(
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

    public static function getById(int $id): Categoria
    {
        return Categoria::find($id);
    }

    public static function all()
    {
        return Categoria::all();
    }

    public static function first()
    {
        return Categoria::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Categoria::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Categoria::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('categorias.nombre', 'like', '%' . $search . '%')
            ->orWhere('categorias.descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allIdsCategorias()
    {
        return Categoria::select('id', DB::raw("CONCAT(id, ' - ', nombre) as name"))->get();
    }

    public static function allcategoriaagente()
    {
        return Categoria::select('id', DB::raw('nombre AS name'));;
    }
}

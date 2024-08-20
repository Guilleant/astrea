<?php

namespace App\Services;

use App\Models\Resena;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class ResenaServices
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
            $registro = Resena::updateOrCreate(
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

    public static function getById(int $id): Resena
    {
        return Resena::find($id);
    }

    public static function all()
    {
        return Resena::all();
    }

    public static function first()
    {
        return Resena::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Resena::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        // Si el usuario es Administrador se muestran todas las reseñas
        $authUserRole = auth()->user()->roles[0]->name;
        if ($authUserRole == 'Administrador') {
            return Resena::orderBy($sortBy['column'], $sortBy['direction'])
                ->where('descripcion', 'like', '%' . $search . '%')
                ->paginate($numItems);
        }

        // Si el usuario es Pautar solo puede ver las reseñas que le han hecho a sus habitaciones
        if ($authUserRole == 'Pautar') {
            return Resena::whereHas('habitacion', function ($query) {
                $query->whereHas('propietario', function ($query) {
                    $query->where('propietarioarrendatario_id', auth()->user()->id);
                });
            })->where('descripcion', 'like', '%' . $search . '%')
                ->orderBy($sortBy['column'], $sortBy['direction'])
                ->paginate($numItems);
        }

        // Si el usuario es Arrendatario solo puede ver las reseñas que ha hecho
        $autorResena = auth()->user()->id;
        return Resena::where('propietarioarrendatario_id', $autorResena)
            ->orderBy($sortBy['column'], $sortBy['direction'])
            ->where('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }
}

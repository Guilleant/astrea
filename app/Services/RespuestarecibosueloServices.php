<?php

namespace App\Services;

use App\Models\Respuestarecibosuelo;
use App\Models\Solicitudrecibo;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class RespuestarecibosueloServices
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

            $registro = Respuestarecibosuelo::updateOrCreate(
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

    public static function getById(int $id): Respuestarecibosuelo
    {
        return Respuestarecibosuelo::find($id);
    }

    public static function all()
    {
        return Respuestarecibosuelo::all();
    }

    public static function first()
    {
        return Respuestarecibosuelo::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Respuestarecibosuelo::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Respuestarecibosuelo::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function paginateconsulta($search, $nroIdent, $sortBy, $numItems = 5)
    {
        // Si no hay número de identificación → retornar paginador vacío
        if (empty($nroIdent)) {
            return new LengthAwarePaginator([], 0, $numItems);
        }

        return Solicitudrecibo::with(['solicitante'])
            ->whereHas('solicitante', function ($q) use ($nroIdent) {
                $q->where('nroIdentificacion', $nroIdent);
            })
            ->orderBy(
                'created_at',
                $sortBy['direction'] // solo tomamos la dirección de $sortBy
            )
            ->paginate($numItems);
    }
}

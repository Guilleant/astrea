<?php

namespace App\Services;

use App\Models\Cuadrouso;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class CuadrousoServices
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

            $registro = Cuadrouso::updateOrCreate(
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

    public static function getById(int $id): Cuadrouso
    {
        return Cuadrouso::find($id);
    }

    public static function all()
    {
        return Cuadrouso::all();
    }

    public static function first()
    {
        return Cuadrouso::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Cuadrouso::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Cuadrouso::with([
            'vigencia',
            'ficha',
            'tratamiento',
            'area'
        ])
            ->where(function ($query) use ($search) {
                $query->where('permitidos', 'like', '%' . $search . '%')
                    ->orWhere('condicionados', 'like', '%' . $search . '%')
                    ->orWhere('altoImpacto', 'like', '%' . $search . '%');
            })
            ->orderBy($sortBy['column'], $sortBy['direction'])
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Cuadrouso::select('id', DB::raw("CONCAT('<<Permitidos>>: ', permitidos, '<<Condicionados>>: ', condicionados, '<<Alto Impacto:>>: ', altoimpacto) as name"))->get();
    }

    public static function allselectByArea($idArea = null)
    {
        return Cuadrouso::select('id', DB::raw("CONCAT('<<Permitidos>>: ', permitidos, '<<Condicionados>>: ', condicionados, '<<Alto Impacto:>>: ', altoimpacto) as name"))
            ->where('area_id', $idArea)
            ->get();
    }
}

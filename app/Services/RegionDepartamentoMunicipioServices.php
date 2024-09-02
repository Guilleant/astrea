<?php

namespace App\Services;

use App\Models\Galeria;
use App\Models\RegionDepartamentoMunicipio;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class RegionDepartamentoMunicipioServices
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
            $galeria = Galeria::updateOrCreate(
                ['ciudad_id' => $data['id']],
                $data['galeria']
            );

            $registro = RegionDepartamentoMunicipio::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data
            );

            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): RegionDepartamentoMunicipio
    {
        return RegionDepartamentoMunicipio::find($id);
    }

    public static function all()
    {
        return RegionDepartamentoMunicipio::all();
    }

    public static function first()
    {
        return RegionDepartamentoMunicipio::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            RegionDepartamentoMunicipio::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        $ciudades = RegionDepartamentoMunicipio::first();

        return $ciudades->orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre_municipio', 'like', '%' . $search . '%')
            ->orWhere('nombre_dpto', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function getPrincipalCities()
    {
        return RegionDepartamentoMunicipio::whereIn('id', [1, 122, 1011, 1081, 948])->get();
    }

    public static function getCityWithHabitacions($cityId = null)
    {
        $query = RegionDepartamentoMunicipio::has('habitaciones')
            ->with(['inmuebles.habitaciones' => function ($query) {
                $query->select('id', 'inmueble_id', 'descripcion');
            }]);

        if ($cityId) {
            $query->where('id', $cityId);
        }

        return $query->get();
    }
}

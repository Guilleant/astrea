<?php

namespace App\Services;

use App\Models\Sector;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class SectorServices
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

            $registro = Sector::updateOrCreate(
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

    public static function getById(int $id): Sector
    {
        return Sector::find($id);
    }

    public static function all()
    {
        return Sector::all();
    }

    public static function first()
    {
        return Sector::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Sector::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Sector::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombreSector', 'like', '%' . $search . '%')
            ->orWhere('descripcionSector', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }
}

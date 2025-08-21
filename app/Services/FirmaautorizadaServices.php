<?php

namespace App\Services;

use App\Models\Firmaautorizada;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class FirmaautorizadaServices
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
            $registro = Firmaautorizada::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );

            $paths = [];
            $exts = [];

            if (isset($data['file'])) {
                if (is_array($data['file'])) {
                    foreach ($data['file'] as $key => $item) {
                        $path = $item->storeAs('firmas', uniqid() . '.' . $item->extension(), 'public');
                        $paths[] = $path;
                        $exts[$path] = $item->extension();
                    }
                } else {
                    $path = $data['file']->storeAs('firmas', uniqid() . '.' . $data['file']->extension(), 'public');
                    $paths[] = $path;
                    $exts[$path] = $data['file']->extension();
                }

                foreach ($paths as $path) {
                    $registro->firma = '';
                    $registro->rutaFirma = $path;
                    $registro->tipoImagen = $exts[$path];
                    $registro->save();
                }
            }

            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id)
    {
        return Firmaautorizada::find($id);
    }

    public static function all($id = null)
    {
        if ($id) {
            return Firmaautorizada::select('*', 'tipoImagen as extension', 'rutaFirma as ruta')->where('id', $id)->get();
        }
        return Firmaautorizada::all();
    }

    public static function first()
    {
        return Firmaautorizada::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Firmaautorizada::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Firmaautorizada::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombrefirma', 'like', '%' . $search . '%')
            ->orWhere('cargoFirma', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect($cargo = null)
    {
        return Firmaautorizada::select('id', 'nombreFirma as name', DB::raw("CONCAT('/storage/', rutaFirma) as avatar"))
            ->where('cargoFirma', 'like', '%' . $cargo . '%')->get();
    }
}

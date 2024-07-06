<?php

namespace App\Services;

use App\Models\documentoInmueble;
use App\Models\Galeria;
use App\Models\Inmueble;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class InmuebleServices
{
    use WithPagination;

    /**
     * Create a new service instance.
     *
     * @return void
     */

    public static function upsert($data)
    {
        DB::beginTransaction();

        try {

            $registro = Inmueble::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );

            $documentos = documentoInmueble::updateOrCreate(
                ['inmueble_id' => $registro->id],
                ['rutadocumentos' => implode(',', $data['documentos'])]
            );

            $galeria = Galeria::updateOrCreate(
                ['inmueble_id' => $registro->id],
                ['rutafoto' =>  $data['galeria']]
            );
            DB::commit();

            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function update($data)
    {
        DB::beginTransaction();
        try {
            $registro = Inmueble::find($data['id']);
            $registro->update($data);
            if ($data['documentos']) {
                $documentos = documentoInmueble::updateOrCreate(
                    ['inmueble_id' => $registro->id],
                    ['rutadocumentos' => implode(',', $data['documentos'])]
                );
            }
            if ($data['galeria']) {
                $galeria = Galeria::updateOrCreate(
                    ['inmueble_id' => $registro->id],
                    ['rutafoto' =>  $data['galeria']]
                );
            }
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Inmueble
    {
        $inmueble = Inmueble::find($id);
        $inmueble['galeria'] = $inmueble->galeria()->get();
        return $inmueble;
    }

    public static function all()
    {
        return Inmueble::all();
    }

    public static function first()
    {
        return Inmueble::first();
    }


    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Inmueble::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Inmueble::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('descripcion', 'like', '%' . $search . '%')
            ->orWhere('direccion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }
}

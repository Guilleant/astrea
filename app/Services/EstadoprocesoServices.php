<?php

namespace App\Services;

use App\Models\Estadoproceso;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class EstadoprocesoServices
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

            $registro = Estadoproceso::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );

            $proeso = ProcesoServices::getById($data['proceso_id']);
            $proeso->estado_id = $data['estado_id'];
            $proeso->save();

            // Manejo de archivos
            $paths = [];
            $exts = [];

            if (isset($data['file'])) {
                if (is_array($data['file'])) {
                    foreach ($data['file'] as $key => $item) {
                        $path = $item->storeAs('evidenciasestadosprocesos', uniqid() . '.' . $item->extension(), 'public');
                        $paths[] = $path;
                        $exts[$path] = $item->extension();
                    }
                } else {
                    $path = $data['file']->storeAs('evidenciasestadosprocesos', uniqid() . '.' . $data['file']->extension(), 'public');
                    $paths[] = $path;
                    $exts[$path] = $data['file']->extension();
                }
            }

            foreach ($paths as $path) {
                $datadocs = [
                    'id' => null,
                    'estadoproceso_id' => $registro?->id,
                    'ruta' => $path,
                ];

                EvidenciaestadoprocesoServices::upsert($datadocs);
            }

            DB::commit();
            return response()->json(['message' => 'OK', 'registro' => $registro], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Estadoproceso
    {
        return Estadoproceso::find($id);
    }

    public static function all()
    {
        return Estadoproceso::all();
    }

    public static function first()
    {
        return Estadoproceso::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Estadoproceso::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Estadoproceso::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombre', 'like', '%' . $search . '%')
            ->orWhere('descripcion', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function getByProcesoId($proceso_id)
    {
        return Estadoproceso::where('proceso_id', $proceso_id)
            ->with('estado')
            ->with('user')
            ->with('evidencias')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}

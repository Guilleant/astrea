<?php

namespace App\Services;

use App\Models\Documento;
use App\Models\Documentotiposolicitud;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class DocumentotiposolicitudServices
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

            $registro = Documentotiposolicitud::updateOrCreate(
                [
                    'id' => $data['id']
                ],
                $data,
            );
            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Documentotiposolicitud
    {
        return Documentotiposolicitud::find($id);
    }

    public static function all()
    {
        return Documentotiposolicitud::all();
    }

    public static function first()
    {
        return Documentotiposolicitud::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Documentotiposolicitud::where('id', $id)->forceDelete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Documentotiposolicitud::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('documento_id', 'like', '%' . $search . '%')
            ->orWhere('tipoSolicitud_id', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function getAllTipo($tipo)
    {
        return Documentotiposolicitud::where('tipoSolicitud_id', $tipo)->get();
    }

    public static function getTextoDocumentos($tipoSolicitudId)
    {
        $documentos = Documentotiposolicitud::where('tiposolicitud_id', $tipoSolicitudId)->get();
        $texto = '';
        foreach ($documentos as $documento) {
            $texto .= $documento->documento->nombreDocumento . ', ';
        }
        return rtrim($texto, ', ');
    }
}

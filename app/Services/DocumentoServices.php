<?php

namespace App\Services;

use App\Models\Documento;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class DocumentoServices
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

            $registro = Documento::updateOrCreate(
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

    public static function getById(int $id): Documento
    {
        return Documento::find($id);
    }

    public static function all()
    {
        return Documento::all();
    }

    public static function first()
    {
        return Documento::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Documento::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Documento::orderBy($sortBy['column'], $sortBy['direction'])
            ->where('nombreDocumento', 'like', '%' . $search . '%')
            ->orWhere('descripcionDocumento', 'like', '%' . $search . '%')
            ->orWhere('abreviaturaDocumento', 'like', '%' . $search . '%')
            ->paginate($numItems);
    }

    public static function allselect()
    {
        return Documento::select('id', 'nombreDocumento as name')->get();
    }

    public static function getDocumentosLeft($alldocs = [])
    {
        return Documento::whereNotIn('id', $alldocs)
            ->select('id', 'nombreDocumento as name')
            ->get();
    }
}

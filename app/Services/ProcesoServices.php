<?php

namespace App\Services;

use App\Models\Demandante;
use App\Models\Proceso;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;


class ProcesoServices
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

            if (!$data['demandante_id']) {
                $datasol = [
                    'id' => $data['id'],
                    'tipodocumento_id' => $data['tipodocumento_id'],
                    'numeroidentificacion' => $data['numeroidentificacion'],
                    'nombre' => $data['nombre'],
                    'telefono' => $data['telefono'],
                    'email' => $data['email'],
                ];

                $registrosol = Demandante::updateOrCreate(
                    [
                        'id' => $datasol['id']
                    ],
                    $datasol,
                );
            } else {
                $registrosol = Demandante::find($data['demandante_id']);
            }

            $dataproceso = [
                'id' => $data['id'],
                'dependencia_id' => $data['dependencia_id'],
                'fechaproceso' => $data['fechaproceso'],
                'numeroproceso' => $data['numeroproceso'],
                'link' => $data['link'],
                'diasrespuesta' => $data['diasrespuesta'],
                'clase_id' => $data['clase_id'],
                'despacho_id' => $data['despacho_id'],
                'abogado_id' => $data['abogado_id'],
                'demandante_id' => $registrosol->id,
                'estado_id' => $data['estado_id'],
                'concepto' => $data['concepto'],
                'monto' => $data['monto'],
                'cerrado' => $data['cerrado'],
            ];

            $registro = Proceso::updateOrCreate(
                [
                    'id' => $dataproceso['id']
                ],
                $dataproceso,
            );

            // Guardar el estado del proceos
            $dataestadoproceso = [
                'id' => null,
                'proceso_id' => $registro->id,
                'estado_id' => $data['estado_id'],
                'diasrespuesta' => $data['diasrespuesta'],
                'user_id' => Auth::user()?->id,
                'file' => $data['file'] ?? null,
            ];

            $respuesta = EstadoprocesoServices::upsert($dataestadoproceso);

            DB::commit();
            return response()->json(['message' => 'OK'], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function getById(int $id): Proceso
    {
        return Proceso::find($id);
    }

    public static function all()
    {
        return Proceso::all();
    }

    public static function first()
    {
        return Proceso::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Proceso::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        if (Auth::user()->hasRole(['Super', 'Administrador', 'Juridica'])) {
            return Proceso::select('procesos.*')
                ->with(['dependencia', 'clase', 'despacho', 'abogado', 'demandante', 'estado'])
                ->join('dependencias', 'dependencias.id', '=', 'procesos.dependencia_id')
                ->join('users', 'dependencias.user_id', '=', 'users.id')
                ->join('demandantes', 'demandantes.id', '=', 'procesos.demandante_id')
                ->where(function ($query) use ($search) {
                    $query->where('procesos.numeroproceso', 'like', '%' . $search . '%')
                        ->orWhere('users.name', 'like', '%' . $search . '%')
                        ->orWhere('demandantes.nombre', 'like', '%' . $search . '%');
                })
                ->orderBy('procesos.' . $sortBy['column'], $sortBy['direction'])
                ->paginate($numItems);
        } elseif (Auth::user()->hasRole(['Dependencia'])) {
            $dependenciaId = DependenciasServices::getByUserId(Auth::user()->id)->first()?->id;
            return Proceso::select('procesos.*')
                ->with(['dependencia', 'clase', 'despacho', 'abogado', 'demandante', 'estado'])
                ->join('dependencias', 'dependencias.id', '=', 'procesos.dependencia_id')
                ->join('users', 'dependencias.user_id', '=', 'users.id')
                ->join('demandantes', 'demandantes.id', '=', 'procesos.demandante_id')
                ->where('procesos.dependencia_id', $dependenciaId)
                ->where(function ($query) use ($search) {
                    $query->where('procesos.numeroproceso', 'like', '%' . $search . '%')
                        ->orWhere('users.name', 'like', '%' . $search . '%')
                        ->orWhere('demandantes.nombre', 'like', '%' . $search . '%');
                })
                ->orderBy('procesos.' . $sortBy['column'], $sortBy['direction'])
                ->paginate($numItems);
        } elseif (Auth::user()->hasRole(['Abogado'])) {
            $abogadoId = AbogadoServices::getByUserId(Auth::user()->id)->first()?->id;
            return Proceso::select('procesos.*')
                ->with(['dependencia', 'clase', 'despacho', 'abogado', 'demandante', 'estado'])
                ->join('dependencias', 'dependencias.id', '=', 'procesos.dependencia_id')
                ->join('users', 'dependencias.user_id', '=', 'users.id')
                ->join('demandantes', 'demandantes.id', '=', 'procesos.demandante_id')
                ->where('procesos.abogado_id', $abogadoId)
                ->where(function ($query) use ($search) {
                    $query->where('procesos.numeroproceso', 'like', '%' . $search . '%')
                        ->orWhere('users.name', 'like', '%' . $search . '%')
                        ->orWhere('demandantes.nombre', 'like', '%' . $search . '%');
                })
                ->orderBy('procesos.' . $sortBy['column'], $sortBy['direction'])
                ->paginate($numItems);
        }
    }
}

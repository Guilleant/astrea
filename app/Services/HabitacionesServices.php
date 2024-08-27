<?php

namespace App\Services;

use App\Models\Caracteristicasinmueblehabitacion;
use App\Models\Galeria;
use App\Models\Habitacion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;

class HabitacionesServices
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

            #  dd($data);
            // Crear o actualizar la habitación
            $Habitacion = Habitacion::updateOrCreate(
                ['id' => $data['id'] ?? null],
                [
                    'inmueble_id' => $data['inmueble_id'],
                    'descripcion' => $data['descripcion'],
                    'precio' => $data['precio'],
                ]
            );



            // Manejar la galería
            $rutasFotos = [];
            foreach ($data['galeria'] as $ruta) {
                Galeria::updateOrCreate(
                    [
                        'inmueble_id' => $data['inmueble_id'],
                        'habitacion_id' => $Habitacion->id,
                        'rutafoto' => $ruta
                    ]
                );
                $rutasFotos[] = $ruta;
            }
            // Eliminar fotos que ya no están presentes
            Galeria::where('habitacion_id', $Habitacion->id)
                ->whereNotIn('rutafoto', $rutasFotos)
                ->delete();

            DB::commit();
            return [
                'success' => true,
                'message' => 'Habitación guardada correctamente',
                'Habitacion' => $Habitacion
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return [
                'success' => false,
                'message' => 'Error al guardar la habitación: ' . $e->getMessage()
            ];
        }
    }
    public static function getById(int $id)
    {
        return Habitacion::find($id);
    }

    public static function getCaracteristicas(int $id)
    {
        return Caracteristicasinmueblehabitacion::where('habitacion_id', $id)->get();
    }

    public static function saveCaracteristicas($habitacion, $caracteristicas)
    {
        # dd($caracteristicas);
        DB::beginTransaction();
        try {
            // Eliminar las características anteriores
            Caracteristicasinmueblehabitacion::where('habitacion_id', $habitacion)->delete();
            // Guardar las nuevas características
            foreach ($caracteristicas as $caracteristica => $descripcion) {
                if (!$descripcion) {
                    $descripcion = null;
                }
                Caracteristicasinmueblehabitacion::create([
                    'habitacion_id' => $habitacion,
                    'caracteristica_id' => $caracteristica,
                    'descripcion' => $descripcion
                ]);
            }
            DB::commit();

            return [
                'success' => true,
                'message' => 'Habitación guardada correctamente',
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function all()
    {
        return Habitacion::all();
    }

    public static function first()
    {
        return Habitacion::first();
    }

    public static function delete($id)
    {
        DB::beginTransaction();
        try {
            Habitacion::find($id)->delete();
            DB::commit();
            return response()->json(['message' => 'OK'], 200);;
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    public static function paginate($search, $sortBy, $numItems = 5)
    {
        return Habitacion::with('inmueble')
            ->when($search, function ($query) use ($search) {
                $query->where('habitacions.descripcion', 'like', '%' . $search . '%')
                    ->orWhereHas('inmueble', function ($q) use ($search) {
                        $q->where('inmuebles.descripcion', 'like', '%' . $search . '%');
                    });
            })
            ->when($sortBy['column'] === 'inmueble.descripcion', function ($query) use ($sortBy) {
                $query->join('inmuebles', 'habitacions.inmueble_id', '=', 'inmuebles.id')
                    ->orderBy('inmuebles.descripcion', $sortBy['direction'])
                    ->select('habitacions.*'); // Asegúrate de seleccionar solo las columnas de habitacions
            }, function ($query) use ($sortBy) {
                $query->orderBy($sortBy['column'], $sortBy['direction']);
            })
            ->paginate($numItems);
    }

    public static function changeState($id, $estado)
    {
        $hab = Habitacion::find($id);

        $hab->estado = $estado;

        $hab->save();
    }

    public static function paginateByUser($search, $sortBy, $numItems = 5)
    {
        $user = Auth::user();
        if ($user->hasRole('Pautar')) {
            $prop = $user->propietarioarrendatario;
            if (isset($prop)) {
                return (Habitacion::where('habitacions.descripcion', 'like', '%' . $search . '%')
                    ->join('inmuebles', 'inmuebles.id', '=', 'habitacions.inmueble_id')
                    ->join('propietarioarrendatarios', 'propietarioarrendatarios.id', '=', 'inmuebles.propietarioarrendatario_id')
                    ->where('propietarioarrendatarios.user_id', '=', $prop->id)
                    ->select('habitacions.*', 'inmuebles.descripcion as descripcioninmueble')
                    ->paginate($numItems));
            }
        }

        return collect([]);
    }
}

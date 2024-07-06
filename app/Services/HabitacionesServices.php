<?php

namespace App\Services;

use App\Models\Caracteristicasinmueblehabitacion;
use App\Models\Galeria;
use App\Models\Habitacion;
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
                    'precio'=>$data['precio'],
                ]
            );

            // Manejar las características
            $caracteristicasIds = [];
            foreach ($data['caracteristicas'] as $caracteristicaId => $descripcion) {

                Caracteristicasinmueblehabitacion::updateOrCreate(
                    [
                        'inmueble_id' => $data['inmueble_id'],
                        'habitacion_id' => $Habitacion->id,
                        'caracteristica_id' => $caracteristicaId
                    ],
                    ['descripcion' => $descripcion]
                );
                $caracteristicasIds[] = $caracteristicaId;
            }
            // Eliminar características que ya no están presentes
            Caracteristicasinmueblehabitacion::where('habitacion_id', $Habitacion->id)
                ->whereNotIn('caracteristica_id', $caracteristicasIds)
                ->delete();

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
    public static function getById(int $id): Habitacion
    {
        return Habitacion::find($id);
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
                $query->where('Habitacions.descripcion', 'like', '%' . $search . '%')
                    ->orWhereHas('inmueble', function ($q) use ($search) {
                        $q->where('inmuebles.descripcion', 'like', '%' . $search . '%');
                    });
            })
            ->when($sortBy['column'] === 'inmueble.descripcion', function ($query) use ($sortBy) {
                $query->join('inmuebles', 'Habitacions.inmueble_id', '=', 'inmuebles.id')
                    ->orderBy('inmuebles.descripcion', $sortBy['direction'])
                    ->select('Habitacions.*'); // Asegúrate de seleccionar solo las columnas de Habitacions
            }, function ($query) use ($sortBy) {
                $query->orderBy($sortBy['column'], $sortBy['direction']);
            })
            ->paginate($numItems);
    }
}

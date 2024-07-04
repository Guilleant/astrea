<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HabitacionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            Schema::disableForeignKeyConstraints();
            DB::table('habitacions')->truncate();

            $data = array(
                // habitaciones de inmuebles de Bogota
                [
                    'id' => 1,
                    'nombre' => 'Habitación en Apartamento Hilton',
                    'descripcion' => 'Habitación en apartamento con 2 camas, 2 zonas comunes y un baño moderno.',
                    'inmueble_id' => 2,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 2,
                    'nombre' => 'Habitación en Casa de Campo',
                    'descripcion' => 'Habitación en casa de campo con 3 camas, amplio espacio y buenas vistas.',
                    'inmueble_id' => 5,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 3,
                    'nombre' => 'Habitación en Mansión Costera',
                    'descripcion' => 'Habitación en mansión en la playa con 4 camas, 3 baños, piscina y varias zonas comunes.',
                    'inmueble_id' => 9,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 4,
                    'nombre' => 'Habitación en Casa de Campo',
                    'descripcion' => 'Habitación en casa de campo con una cama amplia y buenas vistas.',
                    'inmueble_id' => 18,
                    'precio' => 100000,
                    'likes' => 62,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 5,
                    'nombre' => 'Habitación en Apartamento Ocean',
                    'descripcion' => 'Habitación en apartamento de playa con 2 camas y buena conectividad.',
                    'inmueble_id' => 13,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],

                // inmuebles de medellin
                [
                    'id' => 6,
                    'nombre' => 'Habitación en Casa Moderna',
                    'descripcion' => 'Habitación en casa moderna con espacios amplios, buena conectividad, 2 zonas comunes y baño moderno con spa.',
                    'inmueble_id' => 1,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 7,
                    'nombre' => 'Habitación en Apartamento Delux',
                    'descripcion' => 'Habitación en apartamento de lujo con 3 camas.',
                    'inmueble_id' => 6,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 8,
                    'nombre' => 'Habitación en Apartamento Ocean',
                    'descripcion' => 'Habitación en apartamento de playa con 2 camas y vistas hermosas.',
                    'inmueble_id' => 8,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 9,
                    'nombre' => 'Habitación moderna sur de Medellin',
                    'descripcion' => 'Habitación moderno ideal para teletrabajo con espacios adecuados y buena conectividad.',
                    'inmueble_id' => 12,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 10,
                    'nombre' => 'Habitación en Apartamento Hilton',
                    'descripcion' => 'Habitación en apartamento con 4 camas, 3 baños y 6 zonas comunes.',
                    'inmueble_id' => 16,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 11,
                    'nombre' => 'Habitación en Departamento Buen Destino',
                    'descripcion' => 'Habitación con 4 camas y 2 zonas comunes.',
                    'inmueble_id' => 20,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                // habitaciones de inmuebles en barranquilla
                [
                    'id' => 12,
                    'nombre' => 'Habitación en Mansión Ricaurte',
                    'descripcion' => 'Habitación en mansión de 120 metros cuadrados con camas amplias y buenas vistas, zonas comunes y piscina.',
                    'inmueble_id' => 4,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 13,
                    'nombre' => 'Habitación zona sur de barranquilla',
                    'descripcion' => 'Habitación en casa de campo con 3 camas y amplios espacios.',
                    'inmueble_id' => 11,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 14,
                    'nombre' => 'Habitación en Casa de Campo',
                    'descripcion' => 'Habitación en casa de campo con 3 camas y amplios espacios.',
                    'inmueble_id' => 15,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 15,
                    'nombre' => 'Habitación en Casa de Playa',
                    'descripcion' => 'Habitación en casa de playa con una cama, zona para teletrabajo y baño moderno con cristales.',
                    'inmueble_id' => 19,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],

                // habitacion en inmuebles de cali
                [
                    'id' => 16,
                    'nombre' => 'Habitación en Departamento Buen Destino',
                    'descripcion' => 'Habitación con 2 camas, 2 zonas comunes y buenas vistas.',
                    'inmueble_id' => 3,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 17,
                    'nombre' => 'Habitación en Casa de Playa',
                    'descripcion' => 'Habitación en casa de playa con vista al mar, cama grande y 2 baños.',
                    'inmueble_id' => 7,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 18,
                    'nombre' => 'Habitación en Lote 15',
                    'descripcion' => 'Habitación en lote 15, muy cómoda y con excelentes vistas.',
                    'inmueble_id' => 10,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 19,
                    'nombre' => 'Habitación en Mansión Ricaurte',
                    'descripcion' => 'Habitación con 2 camas grandes, baño moderno con spa, vista a la piscina con +6 zonas comunes.',
                    'inmueble_id' => 14,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
                [
                    'id' => 20,
                    'nombre' => 'Habitación en Casa de Campo',
                    'descripcion' => 'Habitación amplia con buena ventilación, una cama grande y vista a bosque.',
                    'inmueble_id' => 17,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible'
                ],
            );
            DB::table('habitacions')->insert($data);
        } catch (\Throwable $th) {
            dd($th);
        } finally {
        }
    }
}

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
                    'descripcion' => 'Habitación en apartamento con 2 camas, 2 zonas comunes y un baño moderno.',
                    'inmueble_id' => 2,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible',
                ],
                [
                    'id' => 2,
                    'descripcion' => 'Habitación en casa de campo con 3 camas, amplio espacio y buenas vistas.',
                    'inmueble_id' => 5,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Revision',
                ],
                [
                    'id' => 3,
                    'descripcion' => 'Habitación en mansión en la playa con 4 camas, 3 baños, piscina y varias zonas comunes.',
                    'inmueble_id' => 9,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Revision',
                ],

                // Habitacion de inmuebles de medellin
                [
                    'id' => 4,
                    'descripcion' => 'Habitación en casa moderna con espacios amplios, buena conectividad, 2 zonas comunes y baño moderno con spa.',
                    'inmueble_id' => 1,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible',
                ],
                [
                    'id' => 5,
                    'descripcion' => 'Habitación en apartamento de lujo con 3 camas.',
                    'inmueble_id' => 6,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Revision',
                ],
                [
                    'id' => 6,
                    'descripcion' => 'Habitación en apartamento de playa con 2 camas y vistas hermosas.',
                    'inmueble_id' => 8,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Revision',
                ],

                // habitaciones de inmuebles en barranquilla
                [
                    'id' => 7,
                    'descripcion' => 'Habitación en mansión de 120 metros cuadrados con camas amplias y buenas vistas, zonas comunes y piscina.',
                    'inmueble_id' => 4,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible',
                ],
                [
                    'id' => 8,
                    'descripcion' => 'Habitación en casa de campo con 3 camas y amplios espacios.',
                    'inmueble_id' => 11,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible',
                ],
                [
                    'id' => 9,
                    'descripcion' => 'Habitación en casa de campo con 3 camas y amplios espacios.',
                    'inmueble_id' => 15,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Revision',
                ],

                // habitacion en inmuebles de cali
                [
                    'id' => 10,
                    'descripcion' => 'Habitación con 2 camas, 2 zonas comunes y buenas vistas.',
                    'inmueble_id' => 3,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Revision',
                ],
                [
                    'id' => 11,
                    'descripcion' => 'Habitación en casa de playa con vista al mar, cama grande y 2 baños.',
                    'inmueble_id' => 7,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible',
                ],
                [
                    'id' => 12,
                    'descripcion' => 'Habitación en lote 15, muy cómoda y con excelentes vistas.',
                    'inmueble_id' => 10,
                    'precio' => 100000,
                    'likes' => 0,
                    'estado' => 'Disponible',
                ],
            );
            DB::table('habitacions')->insert($data);
        } catch (\Throwable $th) {
            dd($th);
        } finally {
        }
    }
}

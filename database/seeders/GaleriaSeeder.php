<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GaleriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            Schema::disableForeignKeyConstraints();
            DB::table('galerias')->truncate();

            $data = array(
                // Imagenes de habitacion en Bogota
                [
                    'id' => 1,
                    'inmueble_id' => null,
                    'habitacion_id' => 1,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion1.jpg',
                    'descripcion' => 'Foto de la primera habitación del primer inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 2,
                    'inmueble_id' => null,
                    'habitacion_id' => 2,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion2.jpg',
                    'descripcion' => 'Foto de la segunda habitación del segundo inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 3,
                    'inmueble_id' => null,
                    'habitacion_id' => 3,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion3.jpg',
                    'descripcion' => 'Foto de la tercera habitación del tercer inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],


                // Imagenes de habitaciones en Medellin
                [
                    'id' => 4,
                    'inmueble_id' => null,
                    'habitacion_id' => 4,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion4.jpg',
                    'descripcion' => 'Foto de la sexta habitación del sexto inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 5,
                    'inmueble_id' => null,
                    'habitacion_id' => 5,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion5.jpg',
                    'descripcion' => 'Foto de la séptima habitación del séptimo inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 6,
                    'inmueble_id' => null,
                    'habitacion_id' => 6,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion6.jpg',
                    'descripcion' => 'Foto de la octava habitación del octavo inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],

                // Imagenes de habitaciones en Barranquilla
                [
                    'id' => 7,
                    'inmueble_id' => null,
                    'habitacion_id' => 7,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion7.jpg',
                    'descripcion' => 'Foto de la segunda habitación del segundo inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 8,
                    'inmueble_id' => null,
                    'habitacion_id' => 8,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion8.jpg',
                    'descripcion' => 'Foto de la tercera habitación del tercer inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 9,
                    'inmueble_id' => null,
                    'habitacion_id' => 9,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion9.jpg',
                    'descripcion' => 'Foto de la cuarta habitación del cuarto inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],

                // Imagenes de habitaciones en Cali
                [
                    'id' => 10,
                    'inmueble_id' => null,
                    'habitacion_id' => 10,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion10.jpg',
                    'descripcion' => 'Foto de la sexta habitación del sexto inmueble',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 11,
                    'inmueble_id' => null,
                    'habitacion_id' => 11,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion7.jpg',
                    'descripcion' => 'Foto de la séptima habitación del séptimo inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 12,
                    'inmueble_id' => null,
                    'habitacion_id' => 12,
                    'ciudad_id' => null,
                    'actividad_id' => null,
                    'rutafoto' => 'public/habitaciones/habitacion4.jpg',
                    'descripcion' => 'Foto de la octava habitación del octavo inmueble.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],

                // Imagenes de ciudades
                [
                    'id' => 21,
                    'inmueble_id' => null,
                    'habitacion_id' => null,
                    'ciudad_id' => 122,
                    'actividad_id' => null,
                    'rutafoto' => 'img/ciudad/barranquilla.avif',
                    'descripcion' => 'Foto de la ciudad de Barranquilla.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 22,
                    'inmueble_id' => null,
                    'habitacion_id' => null,
                    'ciudad_id' => 948,
                    'actividad_id' => null,
                    'rutafoto' => 'img/ciudad/bogota.avif',
                    'descripcion' => 'Foto de la ciudad de Bogotá.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 23,
                    'inmueble_id' => null,
                    'habitacion_id' => null,
                    'ciudad_id' => 1011,
                    'actividad_id' => null,
                    'rutafoto' => 'img/ciudad/cali.avif',
                    'descripcion' => 'Foto de la ciudad de Calí.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => 24,
                    'inmueble_id' => null,
                    'habitacion_id' => null,
                    'ciudad_id' => 1,
                    'actividad_id' => null,
                    'rutafoto' => 'img/ciudad/medellin.avif',
                    'descripcion' => 'Foto de la ciudad de Medellín.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );

            DB::table('galerias')->insert($data);
        } catch (\Throwable $th) {
            dd($th);
        } finally {
        }
    }
}

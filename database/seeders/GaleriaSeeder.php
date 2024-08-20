<?php

namespace Database\Seeders;

use App\Models\Galeria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

use function Livewire\store;
use function PHPSTORM_META\map;

class GaleriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        try {
            Schema::disableForeignKeyConstraints();
            // DB::table('galerias')->truncate();

            // Ruta de las imagenes de las ciudades
            $rutabase = 'img/ciudad/';
            $ciudades = [
                'barranquilla',
                'bogota',
                'cali',
                'medellin',
                'cartagena',
            ];
            $extension = '.avif';
            foreach ($ciudades as $ciudad) {
                $ruta = public_path($rutabase . $ciudad . $extension);

                if (file_exists($ruta)) {
                    // Guardar la imagen en el storage dentro de la carpeta "public"
                    Storage::disk('public')->put($rutabase . $ciudad . $extension, file_get_contents($ruta));
                } else {
                    echo "El archivo $ruta no existe.\n";
                }
            }

            $rutaDefault = public_path('img/ciudad/default.avif');
            if (file_exists($rutaDefault)) {
                // Guardar la imagen en el storage dentro de la carpeta "public"
                Storage::disk('public')->put('img/ciudad/default.avif', file_get_contents($rutaDefault));
            } else {
                echo "El archivo $rutaDefault no existe.\n";
            }

            for ($i = 1; $i <= 1117; $i++) {
                DB::table('galerias')->insert([
                    'ciudad_id' => $i,
                    'rutafoto' => 'img/ciudad/default.avif',
                    'descripcion' => 'Foto de ciudad por defecto.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Imagenes de ciudades
            Galeria::updateOrCreate(
                [
                    'ciudad_id' => 122,
                ],
                [
                    'inmueble_id' => null,
                    'habitacion_id' => null,
                    'ciudad_id' => 122,
                    'actividad_id' => null,
                    'rutafoto' => 'img/ciudad/barranquilla.avif',
                    'descripcion' => 'Vive la experiencia de co-living en Barranquilla. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            Galeria::updateOrCreate([
                'ciudad_id' => 948,
            ], [
                //'id' => 22,
                'inmueble_id' => null,
                'habitacion_id' => null,
                'ciudad_id' => 948,
                'actividad_id' => null,
                'rutafoto' => 'img/ciudad/bogota.avif',
                'descripcion' => 'Vive la experiencia de co-living en Bogotá. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Galeria::updateOrCreate([
                'ciudad_id' => 1011,
            ], [
                //'id' => 23,
                'inmueble_id' => null,
                'habitacion_id' => null,
                'ciudad_id' => 1011,
                'actividad_id' => null,
                'rutafoto' => 'img/ciudad/cali.avif',
                'descripcion' => 'Vive la experiencia de co-living en Cali. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Galeria::updateOrCreate([
                'ciudad_id' => 1,
            ], [
                //'id' => 24,
                'inmueble_id' => null,
                'habitacion_id' => null,
                'ciudad_id' => 1,
                'actividad_id' => null,
                'rutafoto' => 'img/ciudad/medellin.avif',
                'descripcion' => 'Vive la experiencia de co-living en Medellín. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Galeria::updateOrCreate([
                'ciudad_id' => 1081,
            ], [
                //'id' => 25,
                'inmueble_id' => null,
                'habitacion_id' => null,
                'ciudad_id' => 1081,
                'actividad_id' => null,
                'rutafoto' => 'img/ciudad/cartagena.avif',
                'descripcion' => 'Vive la experiencia de co-living en Cartagena. Disfruta de espacios modernos y compartidos, rodeado de gente dinámica y con un sinfín de actividades para disfrutar.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // $data = array(
            //     // Imagenes de habitacion en Bogota
            //     [
            //         //'id' => 1,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 1,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion1.jpg',
            //         'descripcion' => 'Foto de la primera habitación del primer inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 2,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 2,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion2.jpg',
            //         'descripcion' => 'Foto de la segunda habitación del segundo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 3,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 3,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion3.jpg',
            //         'descripcion' => 'Foto de la tercera habitación del tercer inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],


            //     // Imagenes de habitaciones en Medellin
            //     [
            //         //'id' => 4,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 4,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion4.jpg',
            //         'descripcion' => 'Foto de la sexta habitación del sexto inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 5,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 5,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion5.jpg',
            //         'descripcion' => 'Foto de la séptima habitación del séptimo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 6,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 6,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion6.jpg',
            //         'descripcion' => 'Foto de la octava habitación del octavo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],

            //     // Imagenes de habitaciones en Barranquilla
            //     [
            //         //'id' => 7,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 7,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion7.jpg',
            //         'descripcion' => 'Foto de la segunda habitación del segundo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 8,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 8,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion8.jpg',
            //         'descripcion' => 'Foto de la tercera habitación del tercer inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 9,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 9,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion9.jpg',
            //         'descripcion' => 'Foto de la cuarta habitación del cuarto inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],

            //     // Imagenes de habitaciones en Cali
            //     [
            //         //'id' => 10,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 10,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion10.jpg',
            //         'descripcion' => 'Foto de la sexta habitación del sexto inmueble',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 11,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 11,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion7.jpg',
            //         'descripcion' => 'Foto de la séptima habitación del séptimo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 12,
            //         'inmueble_id' => null,
            //         'habitacion_id' => 12,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'habitaciones/habitacion4.jpg',
            //         'descripcion' => 'Foto de la octava habitación del octavo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],


            //     // Imagenes para los inmuebles inmueble_id del 1 al 11
            //     [
            //         //'id' => 31,
            //         'inmueble_id' => 1,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble1.jpg',
            //         'descripcion' => 'Foto del primer inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 32,
            //         'inmueble_id' => 2,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble2.jpg',
            //         'descripcion' => 'Foto del segundo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 33,
            //         'inmueble_id' => 3,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble3.jpg',
            //         'descripcion' => 'Foto del tercer inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 34,
            //         'inmueble_id' => 4,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble4.jpg',
            //         'descripcion' => 'Foto del cuarto inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 35,
            //         'inmueble_id' => 5,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble5.jpg',
            //         'descripcion' => 'Foto del quinto inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 36,
            //         'inmueble_id' => 6,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble6.jpg',
            //         'descripcion' => 'Foto del sexto inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 37,
            //         'inmueble_id' => 7,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble7.jpg',
            //         'descripcion' => 'Foto del séptimo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 38,
            //         'inmueble_id' => 8,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble8.jpg',
            //         'descripcion' => 'Foto del octavo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 39,
            //         'inmueble_id' => 9,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble9.jpg',
            //         'descripcion' => 'Foto del noveno inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 40,
            //         'inmueble_id' => 10,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble10.jpg',
            //         'descripcion' => 'Foto del décimo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 41,
            //         'inmueble_id' => 11,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble2.jpg',
            //         'descripcion' => 'Foto del undécimo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            //     [
            //         //'id' => 42,
            //         'inmueble_id' => 15,
            //         'habitacion_id' => null,
            //         'ciudad_id' => null,
            //         'actividad_id' => null,
            //         'rutafoto' => 'inmuebles/inmueble1.jpg',
            //         'descripcion' => 'Foto del undécimo inmueble.',
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ],
            // );

            // DB::table('galerias')->insert($data);
        } catch (\Throwable $th) {
            dd($th);
        } finally {
        }
    }
}

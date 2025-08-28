<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SectorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "sectors";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i = 1;
        $datos = [
            [1, 'A', 'Tranquilidad y Silencio', 'Hospitales, bibliotecas, guarderías, sanatorios, hogares geriátricos.', 55, 50],
            [2, 'B', 'Tranquilidad y Ruido Moderado', 'Zonas residenciales o exclusivamente destinadas para desarrollo habitacional, hotelería y hospedajes.', 65, 55],
            [3, 'B', 'Tranquilidad y Ruido Moderado', 'Universidades, colegios, escuelas, centros de estudio e investigación.', 65, 55],
            [4, 'B', 'Tranquilidad y Ruido Moderado', 'Parques en zonas urbanas diferentes a los parque mecánicos al aire libre', 65, 55],
            [5, 'C', 'Sector C', 'Zonas con usos permitidos comerciales, como centros comerciales, almacenes, locales o instalaciones de tipo comercial, talleres de mecánica automotriz e industrial, centros deportivos y recreativos, gimnasios, restaurantes, bares, tabernas, discotecas, bingos, casinos.', 70, 60],
            [6, 'C', 'Sector C', 'Zonas con usos permitidos de oficinas ', 65, 55],
            [7, 'C', 'Sector C', 'Zonas con usos institucionales ', 65, 55],
            [8, 'C', 'Sector C', 'Zonas con otros usos relacionados como parques mecánicos al aire libre, áreas destinadas s espectáculos públicos al aire libre', 80, 75],
            [9, 'D', 'Zona suburbana o Rural de tranquilidad y Ruido Moderado', 'Residencial suburbana', 55, 50],
            [10, 'D', 'Zona suburbana o Rural de tranquilidad y Ruido Moderado', 'Rural habitada destinada a explotación agropecuaria', 55, 50],
            [11, 'D', 'Zona suburbana o Rural de tranquilidad y Ruido Moderado', 'Zonas de recreación y descanso, como parques naturales y reservas naturales ', 55, 50],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'nombreSector' => $reg[1],
                'descripcionSector' => $reg[2],
                'subSector' => $reg[3],
                'db_dia' => $reg[4],
                'db_noche' => $reg[5],

                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TratamientosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "Tratamientos";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i=1;
        $datos = [
            [1, 'Conservación ','E5C8EA'],
            [2, 'Consolidación moderada ','E7E6E6'],
            [3, 'Consolidación alta','BDD7EE'],
            [4, 'Mejoramiento Integral ','FFE0A3'],
            [5, 'Desarrollo Urbano ','DEB9AA'],
            [6, 'Renovación Urbana ','CF7790'],
            [7, 'Consolidación de  equipamientos ','3687A0'],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'nombreTto' => $reg[1],
                'colorTto' => $reg[2],
               
                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class FichasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "fichas";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i = 1;
        $datos = [
            [1, 'Ficha 1'],
            [2, 'Ficha 2'],
            [3, 'Ficha 3'],
            [4, 'Ficha 4'],
            [5, 'Ficha 5'],
            [6, 'Ficha 6'],
            [7, 'Ficha 7'],
            [8, 'Ficha 8'],
            [9, 'Ficha 9'],
            [10, 'Ficha 10'],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'nombreFicha' => $reg[1],
                'descripcion' => $reg[1],
                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}

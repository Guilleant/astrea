<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AreasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "areas";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i=1;
        $datos = [
            [1, 'Dotacional ','2B6CA7'],
            [2, 'Residencial ','FFFF00'],
            [3, 'Comercial ','FF0000'],
            [4, 'Área Urbana Integral','CEA2C9'],
            [5, 'Industrial ','9933FF'],
            [6, 'Residencial neto ','ED7D31'],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'nombreArea' => $reg[1],
                'colorArea' => $reg[2],

                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}

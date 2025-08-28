<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DocumentosTipoSolicitudsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "documentotiposolicituds";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i = 1;
        $datos = [
            [1, 3, 1, 1],
            [2, 4, 1, 1],
            [3, 6, 1, 1],
            [4, 3, 2, 1],
            [5, 4, 2, 1],
            [6, 2, 2, 1],
            [7, 1, 2, 1],
            [8, 3, 3, 1],
            [9, 5, 3, 1],
            [10, 2, 3, 1],
            [11, 1, 3, 1],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'documento_id' => $reg[1],
                'tipoSolicitud_id' => $reg[2],
                'activoSN' => $reg[3],

                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DestinosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "Destinos";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i=1;
        $datos = [
            [1, 'A','HABITACIONAL'],
            [2, 'B','INDUSTRIAL'],
            [3, 'C','COMERCIAL'],
            [4, 'D','AGROPECUARIO'],
            [5, 'E','MINERO'],
            [6, 'F','CULTURAL'],
            [7, 'G','RECREACIONAL'],
            [8, 'H','SALUBRIDAD'],
            [9, 'I','INSTITUCIONAL'],
            [10, 'J','EDUCATIVO'],
            [11, 'K','RELIGIOSO'],
            [12, 'L','AGRICOLA'],
            [13, 'M','PECUARIO'],
            [14, 'N','AGROINDUSTRIAL'],
            [15, 'O','FORESTAL'],
            [16, 'P','USO PUBLICO'],
            [17, 'Q','SERVICIOS ESPECIALES'],
            [18, 'R','LOTE URBANIZABLE NO URBANIZADO'],
            [19, 'S','LOTE URBANIZADO NO CONSTUIDO Y/O EDIFICADO'],
            [20, 'T','LOTE NO URBANIZABLE'],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'letraDestino' => $reg[1],
                'nombreDestino' => $reg[2],
                
                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}

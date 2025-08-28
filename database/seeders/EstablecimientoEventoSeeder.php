<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EstablecimientoEventoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "establecimientoEventos";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i = 1;
        $datos = [
            [0, 'No Razón Social-Evento', 2, 0, 'No representante legal', 'No dirección Establecimiento'],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'razonSocial_Evento' => $reg[1],
                'tipoidentificacion_id' => $reg[2],
                'identificacionRepresentante' => $reg[3],
                'nombreRepresentante' => $reg[4],
                'direccionEstablecimiento_Evento' => $reg[5],

                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}

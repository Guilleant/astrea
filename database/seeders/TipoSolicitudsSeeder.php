<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TipoSolicitudsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "tiposolicituds";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i=1;
        $datos = [
            [1, 'Nuevo Certificado de uso de suelos ','Se considera Nuevo cuando es por primera vez que van a a solicituar la certificación.'],
            [2, 'Renovación Certificado de uso de suelos','Renovación, es cuando se va a solicitar un certificado de uso de suelos deun predio que ya le han emitido certificados.'],
            [3, 'Certificado de Emisión de Ruidos','Expedido por la secretaría de medio ambientes'],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'nombreTipoSolicitud' => $reg[1],
                'descripcionTipoSolicitud' => $reg[2],

                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}

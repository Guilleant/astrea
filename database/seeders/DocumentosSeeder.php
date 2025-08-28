<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DocumentosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Nombre de la tabla
        $tabla = "documentos";

        Schema::disableForeignKeyConstraints();

        //Eliminar el contenido de la tabla antes de insertar los datos de prueba
        DB::table($tabla)->truncate();

        //Array con los datos
        $i=1;
        $datos = [
            [1, 'Cédula de Ciudadanía ', 'CCiu','En el documento de identificación que tiene el representante legal'],
            [2, 'Cámara de comercio ', 'CCom','Matrícula mercantil del establecimiento'],
            [3, 'Comprobante de consignación', 'CCon','Documento digitalizado en el que se refleje el pago por el certificado solicitado'],
            [4, 'Referencia Catastral', 'RCat','Documento escaneado de la referencia catastral expedida por la oficina de atención al cliente en el tema de catastro.'],
            [5, 'Certificado de uso de suelos (Para solcitud de Emisión de Ruidos)', 'CSue','Documento digitalizado del certificado de uso de suelos.'],
            [6, 'Otros documentos', 'Otros','Documentos digitalizados  y en un solo paquete que desee adjuntar a las solicitudes.'],
        ];

        //Insertar los datos
        //$i=1;
        foreach ($datos as $reg) {
            DB::table($tabla)->insert([
                'id' => $reg[0],
                'nombreDocumento' => $reg[1],
                'abreviaturaDocumento' => $reg[2],
                'descripcionDocumento' => $reg[3],

                //Fecha y hora de Inserción y Actualización
                'created_at' => date("Y-m-d H:i:s"),
                'updated_at' => date("Y-m-d H:i:s"),
            ]);
        }
    }
}

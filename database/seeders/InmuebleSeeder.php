<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InmuebleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            Schema::disableForeignKeyConstraints();

            DB::table('inmuebles')->truncate();
            $data = array(
                // Inmuebles en medellin
                [
                    'id' => 1,
                    'propietarioarrendatario_id' => 2,
                    'descripcion' => 'Casa moderna con espacios amplios y espacio de trabajo moderno y cómodo',
                    'direccion' => 'Calle 123, Barrio Moderno',
                    'ciudad_id' => 1,
                    'matriculainmobiliaria' => 'MI123456789',
                    'ubicaciongps' => '{"lat": "4.710989", "lng": "-74.072090"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 1,
                ],
                [
                    'id' => 6,
                    'propietarioarrendatario_id' => 2,
                    'descripcion' => 'Apartamento de lujo con 3 habitaciones, 2 baños, 1 piscina y amplios espacios',
                    'direccion' => 'Calle 32, Edificio Delux',
                    'ciudad_id' => 1,
                    'matriculainmobiliaria' => 'MI654321987',
                    'ubicaciongps' => '{"lat": "3.421580", "lng": "-76.520500"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 3,
                ],
                [
                    'id' => 8,
                    'propietarioarrendatario_id' => 2,
                    'descripcion' => 'Apartamento de playa con 3 habitaciones, 2 baños, 1 piscina y amplios espacios',
                    'direccion' => 'Calle del Mar, Edificio Ocean',
                    'ciudad_id' => 1,
                    'matriculainmobiliaria' => 'MI654987321',
                    'ubicaciongps' => '{"lat": "12.567380", "lng": "-81.697380"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 2,
                ],


                // Inmuebles en Bogota
                [
                    'id' => 2,
                    'propietarioarrendatario_id' => 2,
                    'descripcion' => 'Apartamento con 24 habitaciones, 6 zonas comunes y amplios espacios',
                    'direccion' => 'Avenida 456, Edificio Hilton',
                    'ciudad_id' => 948,
                    'matriculainmobiliaria' => 'MI987654321',
                    'ubicaciongps' => '{"lat": "6.244203", "lng": "-75.581212"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 2,
                ],
                [
                    'id' => 5,
                    'propietarioarrendatario_id' => 2,
                    'descripcion' => 'Casa de campo con 3 habitaciones, 2 baños, 1 piscina y amplios espacios',
                    'direccion' => 'Vereda La Campiña',
                    'ciudad_id' => 948,
                    'matriculainmobiliaria' => 'MI321654987',
                    'ubicaciongps' => '{"lat": "4.144381", "lng": "-73.626640"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 2,
                ],
                [
                    'id' => 9,
                    'propietarioarrendatario_id' => 2,
                    'descripcion' => 'Mansión en la playa con 6 habitaciones, 2 piscinas y espacios muy cómodos',
                    'direccion' => 'Bahía Grande, Mansión 5',
                    'ciudad_id' => 948,
                    'matriculainmobiliaria' => 'MI987321654',
                    'ubicaciongps' => '{"lat": "11.242900", "lng": "-74.211020"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 3,
                ],


                // Inmuebles en cali
                [
                    'id' => 3,
                    'propietarioarrendatario_id' => 3,
                    'descripcion' => 'Departamento con 4 habitaciones, 2 zonas comunes, 2 baños y espacios para teletrabajo',
                    'direccion' => 'Calle 789, Edificio Buen Destino',
                    'ciudad_id' => 1011,
                    'matriculainmobiliaria' => 'MI123654789',
                    'ubicaciongps' => '{"lat": "3.437220", "lng": "-76.522499"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 3,
                ],
                [
                    'id' => 7,
                    'propietarioarrendatario_id' => 2,
                    'descripcion' => 'Casa de playa con 3 habitaciones, 2 baños, 1 piscina y amplios espacios',
                    'direccion' => 'Playa Blanca, Lote 7',
                    'ciudad_id' => 1011,
                    'matriculainmobiliaria' => 'MI789456123',
                    'ubicaciongps' => '{"lat": "10.968540", "lng": "-74.781320"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 1,
                ],
                [
                    'id' => 10,
                    'propietarioarrendatario_id' => 2,
                    'descripcion' => 'Villa con 5 habitaciones, 4 baños, jardín y piscina privada',
                    'direccion' => 'Villa del Sol, Lote 3',
                    'ciudad_id' => 1011,
                    'matriculainmobiliaria' => 'MI321987654',
                    'ubicaciongps' => '{"lat": "12.919640", "lng": "-74.778030"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 1,
                ],


                // Inmuebles en barranquilla
                [
                    'id' => 4,
                    'propietarioarrendatario_id' => 3,
                    'descripcion' => 'Mansión de 120 metros cuadrados, 9 habitaciones, con 2 piscinas, 4 baños y amplios espacios',
                    'direccion' => 'Carrera 12, Barrio Ricaurte',
                    'ciudad_id' => 122,
                    'matriculainmobiliaria' => 'MI987123654',
                    'ubicaciongps' => '{"lat": "4.609710", "lng": "-74.081750"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 1,
                ],
                [
                    'id' => 11,
                    'propietarioarrendatario_id' => 3,
                    'descripcion' => 'Chalet con 4 habitaciones, 3 baños, sala de juegos y vista a la montaña',
                    'direccion' => 'Montaña Azul, Chalet 7',
                    'ciudad_id' => 122,
                    'matriculainmobiliaria' => 'MI987654123',
                    'ubicaciongps' => '{"lat": "4.570870", "lng": "-74.297330"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 2,
                ],
                [
                    'id' => 15,
                    'propietarioarrendatario_id' => 2,
                    'descripcion' => 'Residencia con 4 habitaciones, 3 baños, granja y amplios jardines',
                    'direccion' => 'Vereda Los Naranjos, Finca 8',
                    'ciudad_id' => 122,
                    'matriculainmobiliaria' => 'MI789123654',
                    'ubicaciongps' => '{"lat": "4.622710", "lng": "-74.110830"}',
                    //'servicio_id' => 4,
                    'categoria_id' => 3,
                ],
            );
            DB::table('inmuebles')->insert($data);
        } catch (\Throwable $e) {
            dd($e);
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}

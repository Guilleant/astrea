<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class BasicosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            Schema::disableForeignKeyConstraints();
            DB::beginTransaction();

            DB::table('servicios')->truncate();
            $data = array(
                ['id' => 1, 'nombre' => 'Rent to Rent', 'descripcion' => 'Arrendar para arrendar', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Buy to Rent', 'descripcion' => 'Comprar, modificar para arrendar', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Buy to Sell', 'descripcion' => 'Comprar, adecuar y vender', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Remodel to Rent', 'descripcion' => 'Remodelar para que el propietario arriende', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            );
            DB::table('servicios')->insert($data);

            DB::table('tipoidentificacions')->truncate();
            $data = array(
                ['id' => 1, 'nombre' => 'CC', 'descripcion' => 'Cédula de ciudadanía', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'CE', 'descripcion' => 'Cédula de Extranjería', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'PS', 'descripcion' => 'Pasaporte', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            );
            DB::table('tipoidentificacions')->insert($data);

            DB::table('grupos')->truncate();
            $data = array(
                ['id' => 1, 'nombre' => 'Jóvenes trabajadores', 'descripcion' => 'Jóvenes trabaadores', 'grupo_id' => null, 'tipo' => 'Arrendatario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Profesionales trasladados', 'descripcion' => 'Profesionales trasladados', 'grupo_id' => null, 'tipo' => 'Arrendatario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Nómadas digitales', 'descripcion' => 'Nómadas digitales', 'grupo_id' => null, 'tipo' => 'Arrendatario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Personas adultas', 'descripcion' => 'Personas adultas', 'grupo_id' => null, 'tipo' => 'Arrendatario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],

                ['id' => 5, 'nombre' => 'Propietarios para vender o arrendar', 'descripcion' => 'Propietarios para vender o arrendar', 'grupo_id' => null, 'tipo' => 'Propietario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 6, 'nombre' => 'Personas que desean negocio de arriendo', 'descripcion' => 'Personas que desean negocio de arriendo', 'grupo_id' => null, 'tipo' => 'Propietario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],

            );
            DB::table('grupos')->insert($data);

            DB::table('bancos')->truncate();
            $data = array(
                ['id' => 1, 'nombre' => 'Banco Agrario de Colombia', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Banco AV Villas', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Banco BBVA', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Banco BCSC', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 5, 'nombre' => 'Banco Citibank', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 6, 'nombre' => 'Banco Coopcentral', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 7, 'nombre' => 'Banco Davivienda', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 8, 'nombre' => 'Banco de Bogotá', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 9, 'nombre' => 'Banco de la República', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 10, 'nombre' => 'Banco de Occidente', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 11, 'nombre' => 'Banco Falabella', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 12, 'nombre' => 'Banco Finandina', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 13, 'nombre' => 'Banco GNB Sudameris', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 14, 'nombre' => 'Banco Itaú Corpbanca Colombia S.A.', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 15, 'nombre' => 'Banco Mundo Mujer', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 16, 'nombre' => 'Banco Pichincha', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 17, 'nombre' => 'Banco Popular', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 18, 'nombre' => 'Banco Credifinanciera', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 19, 'nombre' => 'Banco Santander de Negocios Colombia S.A', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 20, 'nombre' => 'Bancamia S.A.', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 21, 'nombre' => 'Banco Serfinanza', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 22, 'nombre' => 'Bancoldex', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 23, 'nombre' => 'Bancolombia', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 24, 'nombre' => 'Bancoomeva', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            );
            DB::table('bancos')->insert($data);

            DB::table('roles')->truncate();
            Role::create(
                ['name' => 'administrador']
            );

            Role::create(
                ['name' => 'arrendatario']
            );

            Role::create(
                ['name' => 'arrendador']
            );

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}

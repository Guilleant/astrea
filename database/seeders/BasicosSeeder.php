<?php

namespace Database\Seeders;

use App\Actions\Fortify\CreateNewUser;
use App\Models\Propietarioarrendatario;
use App\Models\User;
use GuzzleHttp\Promise\Create;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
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

            DB::table('servicios')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'Rent to Rent', 'descripcion' => 'Arrendar para arrendar', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Buy to Rent', 'descripcion' => 'Comprar, modificar para arrendar', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Buy to Sell', 'descripcion' => 'Comprar, adecuar y vender', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Remodel to Rent', 'descripcion' => 'Remodelar para que el propietario arriende', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            );
            DB::table('servicios')->insert($data);

            DB::table('tipoidentificacions')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'CC', 'descripcion' => 'Cédula de ciudadanía', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'CE', 'descripcion' => 'Cédula de Extranjería', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'PS', 'descripcion' => 'Pasaporte', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            );
            DB::table('tipoidentificacions')->insert($data);

            DB::table('grupos')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'Jóvenes trabajadores', 'descripcion' => 'Jóvenes trabaadores', 'grupo_id' => null, 'tipo' => 'Arrendatario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Profesionales trasladados', 'descripcion' => 'Profesionales trasladados', 'grupo_id' => null, 'tipo' => 'Arrendatario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Nómadas digitales', 'descripcion' => 'Nómadas digitales', 'grupo_id' => null, 'tipo' => 'Arrendatario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Personas adultas', 'descripcion' => 'Personas adultas', 'grupo_id' => null, 'tipo' => 'Arrendatario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],

                ['id' => 5, 'nombre' => 'Propietarios para vender o arrendar', 'descripcion' => 'Propietarios para vender o arrendar', 'grupo_id' => null, 'tipo' => 'Propietario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 6, 'nombre' => 'Personas que desean negocio de arriendo', 'descripcion' => 'Personas que desean negocio de arriendo', 'grupo_id' => null, 'tipo' => 'Propietario', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],

            );
            DB::table('grupos')->insert($data);

            DB::table('bancos')->delete();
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

            DB::table('caracteristicas')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'Caracerística 1', 'descripcion' => 'Caracteristica 1', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Caracerística 2', 'descripcion' => 'Caracteristica 2', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Caracerística 3', 'descripcion' => 'Caracteristica 3', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Caracerística 4', 'descripcion' => 'Caracteristica 4', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],

            );
            DB::table('caracteristicas')->insert($data);

            DB::table('categorias')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'Categoria 1', 'descripcion' => 'Categoria 1', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Categoria 2', 'descripcion' => 'Categoria 2', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Categoria 3', 'descripcion' => 'Categoria 3', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Categoria 4', 'descripcion' => 'Categoria 4', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],

            );
            DB::table('categorias')->insert($data);

            DB::table('tipovaloracions')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'Huella de carbono', 'descripcion' => 'Huella de carbono', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Servicios', 'descripcion' => 'Servicios', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Seguridad', 'descripcion' => 'Seguridad', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Calidad transporte', 'descripcion' => 'Calidad transporte', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],

            );
            DB::table('tipovaloracions')->insert($data);

            DB::table('tipomovilidads')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'Transporte', 'descripcion' => 'Transporte', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Gimnasios', 'descripcion' => 'Gimnasios', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Restaurantes', 'descripcion' => 'Restaurantes', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Parques', 'descripcion' => 'Parques', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],

            );
            DB::table('tipomovilidads')->insert($data);

            DB::table('plans')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'Iniciando', 'descripcion' => '1 publicación grátis por 15 días', 'minhabitaciones' => 1, 'maxhabitaciones' => 1, 'retomar' => 'No', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Basico', 'descripcion' => 'De 1 a 2 habitaciones', 'minhabitaciones' => 1, 'maxhabitaciones' => 2, 'retomar' => 'Si', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Premiun', 'descripcion' => 'Pautar 3 o más habitaciones', 'minhabitaciones' => 1, 'maxhabitaciones' => 9999, 'retomar' => 'Si', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            );
            DB::table('plans')->insert($data);

            DB::table('servicioplans')->delete();
            $data = array(
                ['id' => 1, 'plan_id' => 1, 'nombre' => 'Cortesía 15 días', 'dias' => 15, 'valor' => 0, 'fijo' => 'Si', 'paginaprincipal' => 'No', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'plan_id' => 2, 'nombre' => 'Básico 15 días', 'dias' => 15, 'valor' => 0, 'fijo' => 'Si', 'paginaprincipal' => 'No', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'plan_id' => 2, 'nombre' => 'Básico 30 días', 'dias' => 30, 'valor' => 0, 'fijo' => 'Si', 'paginaprincipal' => 'No', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'plan_id' => 3, 'nombre' => 'Premium 15 días', 'dias' => 15, 'valor' => 0, 'fijo' => 'Si', 'paginaprincipal' => 'No', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 5, 'plan_id' => 3, 'nombre' => 'premiun 30 días', 'dias' => 30, 'valor' => 0, 'fijo' => 'Si', 'paginaprincipal' => 'No', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 6, 'plan_id' => null, 'nombre' => 'Principal 15 días', 'dias' => 15, 'valor' => 25000, 'fijo' => 'Si', 'paginaprincipal' => 'Si', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 7, 'plan_id' => null, 'nombre' => 'Principal 30 días', 'dias' => 30, 'valor' => 45000, 'fijo' => 'Si', 'paginaprincipal' => 'Si', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            );
            DB::table('servicioplans')->insert($data);

            DB::table('roles')->delete();

            Role::create(
                ['name' => 'Ninguno']
            );

            Role::create(
                ['name' => 'Administrador']
            );

            Role::create(
                ['name' => 'Arrendatario']
            );

            Role::create(
                ['name' => 'Pautar']
            );

            // DB::table('propietarioarrendatarios')->delete();

            User::updateOrCreate(
                [
                    'email' => 'Administrador@pssucre.com',
                ],
                [
                    'name' => 'Administrador',
                    'email' => 'Administrador@pssucre.com',
                    'type' => 'Interno',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Administrador');

            $externo = User::updateOrCreate(
                [
                    'email' => 'pautar@bluely.com',
                ],
                [
                    'name' => 'Usuario Pauta',
                    'email' => 'pautar@bluely.com',
                    'type' => 'Externo',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Pautar');

            Propietarioarrendatario::updateOrCreate(
                [
                    'id' => $externo->id,
                ],
                [
                    'tipoidentificacion_id' => null,
                    'nroidentificacion' => null,
                    'razonsocial' => $externo->name,
                    'direccion' => null,
                    'telefono' => null,
                    'email' => $externo->email,
                    'tipo' => 'Pautar',
                    'grupo_id' => null,
                    'user_id' => $externo->id,
                ]
            );

            $externo = User::updateOrCreate(
                [
                    'email' => 'arrendatario@bluely.com',
                ],
                [
                    'name' => 'Antonio Marquez',
                    'email' => 'arrendatario@bluely.com',
                    'type' => 'Externo',
                    'password' => Hash::make('password'),
                ]
            )->assignRole('Arrendatario');

            Propietarioarrendatario::updateOrCreate(
                [
                    'id' => $externo->id,
                ],
                [
                    'tipoidentificacion_id' => null,
                    'nroidentificacion' => null,
                    'razonsocial' => $externo->name,
                    'direccion' => null,
                    'telefono' => null,
                    'email' => $externo->email,
                    'tipo' => 'Pautar',
                    'grupo_id' => null,
                    'user_id' => $externo->id,
                ]
            );

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}

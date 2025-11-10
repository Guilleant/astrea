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

            // DB::table('empresas')->delete();
            // $data = array(
            //     ['id' => 1, 'nombre' => 'Alcaldía de Corozal', 'direccion' => 'Corozal', 'telefono' => '2840000', 'ciudad_id' => 1051,  'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            // );
            // DB::table('empresas')->insert($data);

            DB::table('roles')->delete();

            Role::create(
                ['name' => 'Ninguno']
            );

            Role::create(
                ['name' => 'Super']
            );

            Role::create(
                ['name' => 'Administrador']
            );

            Role::create(
                ['name' => 'Juridica']
            );

            Role::create(
                ['name' => 'Dependencia']
            );

            Role::create(
                ['name' => 'Abogado']
            );

            // 1
            User::updateOrCreate(
                [
                    'email' => 'inguillermo.gonzalez@gmail.com',
                ],
                [
                    'name' => 'Guillermo Gonzalez Marquez',
                    'email' => 'inguillermo.gonzalez@gmail.com',
                    'space' => 'Interno',
                    'type' => 'Super',
                    'password' => Hash::make('Pr0th35$')
                ]
            )->assignRole('Super');

            // 2
            User::updateOrCreate(
                [
                    'email' => 'angginy.padilla@gmail.com',
                ],
                [
                    'name' => 'Anyini Padilla Ruiz',
                    'email' => 'angginy.padilla@gmail.com',
                    'space' => 'Interno',
                    'type' => 'Super',
                    'password' => Hash::make('94021717619')
                ]
            )->assignRole('Super');

            // 3
            User::updateOrCreate(
                [
                    'email' => 'dependencia1@corozal.gov.co',
                ],
                [
                    'name' => 'Dependencia 1',
                    'email' => 'dependencia1@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Dependencia');

            // 4
            User::updateOrCreate(
                [
                    'email' => 'dependencia2@corozal.gov.co',
                ],
                [
                    'name' => 'Dependencia 2',
                    'email' => 'dependencia2@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Dependencia');

            // 5
            User::updateOrCreate(
                [
                    'email' => 'dependencia3@corozal.gov.co',
                ],
                [
                    'name' => 'Dependencia 3',
                    'email' => 'dependencia3@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Dependencia');

            // 6
            User::updateOrCreate(
                [
                    'email' => 'abogado1@corozal.gov.co',
                ],
                [
                    'name' => 'Abogado 1',
                    'email' => 'abogado1@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Abogado');

            // 7
            User::updateOrCreate(
                [
                    'email' => 'abogado2@corozal.gov.co',
                ],
                [
                    'name' => 'Abogado 2',
                    'email' => 'abogado2@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Abogado');

            // 8
            User::updateOrCreate(
                [
                    'email' => 'abogado3@corozal.gov.co',
                ],
                [
                    'name' => 'Abogado 3',
                    'email' => 'abogado3@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Abogado');

            User::updateOrCreate(
                [
                    'email' => 'juridica@corozal.gov.co',
                ],
                [
                    'name' => 'Juridica',
                    'email' => 'juridica@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Juridica');

            DB::commit();

            // Estados
            $tabla = "estados";
            //Eliminar el contenido de la tabla antes de insertar los datos de prueba
            DB::table($tabla)->truncate();

            //Array con los datos
            $datos = [
                [1, 'Admisión', 3],
                [2, 'Contestación', 3],
                [3, 'Audiencia Inicial', 3],
                [4, 'Audiencia Prueba', 3],
                [5, 'Alegato', 3],
                [6, 'Sentencia', 3],
                [7, 'Apelación', 3],
                [8, 'Fallo de segunda instancia', 3],

            ];

            //Insertar los datos
            foreach ($datos as $reg) {
                DB::table($tabla)->insert([
                    'id' => $reg[0],
                    'nombre' => $reg[1],
                    'diasrespuesta' => $reg[2],
                    //Fecha y hora de Inserción y Actualización
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                ]);
            }

            //Array con los datos Entidades
            $tabla = "entidads";
            //Eliminar el contenido de la tabla antes de insertar los datos de prueba
            DB::table($tabla)->truncate();

            $datos = [
                [1, '8028028022', 'Alcaldía de Corozal', 'Corozal', '6052847596', 'alcaldia@corozal.gov.co'],
            ];

            //Insertar los datos
            foreach ($datos as $reg) {
                DB::table($tabla)->insert([
                    'id' => $reg[0],
                    'nit' => $reg[1],
                    'nombre' => $reg[2],
                    'direccion' => $reg[3],
                    'telefono' => $reg[4],
                    'email' => $reg[5],
                    //Fecha y hora de Inserción y Actualización
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                ]);
            }

            //Array con los datos Entidades
            $tabla = "dependencias";
            //Eliminar el contenido de la tabla antes de insertar los datos de prueba
            DB::table($tabla)->truncate();

            $datos = [
                [1, 1, 3],
                [2, 1, 4],
                [3, 1, 5],
            ];

            //Insertar los datos
            foreach ($datos as $reg) {
                DB::table($tabla)->insert([
                    'id' => $reg[0],
                    'entidad_id' => $reg[1],
                    'user_id' => $reg[2],
                    //Fecha y hora de Inserción y Actualización
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                ]);
            }

            //Array con los datos Agobados
            $tabla = "abogados";
            //Eliminar el contenido de la tabla antes de insertar los datos de prueba
            DB::table($tabla)->truncate();

            $datos = [
                [1, 1, 6, 1, 1234567, '3042354569'],
                [2, 2, 7, 1, 1234568, '3042354568'],
                [3, 3, 8, 1, 1234569, '3042354567'],
            ];

            //Insertar los datos
            foreach ($datos as $reg) {
                DB::table($tabla)->insert([
                    'id' => $reg[0],
                    'dependencia_id' => $reg[1],
                    'user_id' => $reg[2],
                    'tipodocumento_id' => $reg[3],
                    'numeroidentificacion' => $reg[4],
                    'telefono' => $reg[5],
                    //Fecha y hora de Inserción y Actualización
                    'created_at' => date("Y-m-d H:i:s"),
                    'updated_at' => date("Y-m-d H:i:s"),
                ]);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}

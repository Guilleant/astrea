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

            DB::table('empresas')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'Parquesoft Sincelejo', 'direccion' => 'Sincelejo', 'telefono' => '28209876', 'ciudad_id' => 767,  'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Unicórdoba', 'direccion' => 'Montería', 'telefono' => '28209874', 'ciudad_id' => 377,  'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Gobernación de Sucre', 'direccion' => 'Sinceleo', 'telefono' => '28209823', 'ciudad_id' => 767,  'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            );
            DB::table('empresas')->insert($data);

            DB::table('categorias')->delete();
            $data = array(
                ['id' => 1, 'nombre' => 'Caracerística 1', 'descripcion' => 'Caracteristica 1', 'tiempo' => 1, 'unidad' => 'Dias', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 2, 'nombre' => 'Caracerística 2', 'descripcion' => 'Caracteristica 2', 'tiempo' => 1, 'unidad' => 'Dias', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 3, 'nombre' => 'Caracerística 3', 'descripcion' => 'Caracteristica 3', 'tiempo' => 1, 'unidad' => 'Dias', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
                ['id' => 4, 'nombre' => 'Caracerística 4', 'descripcion' => 'Caracteristica 4', 'tiempo' => 1, 'unidad' => 'Dias', 'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],

            );
            DB::table('categorias')->insert($data);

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
                ['name' => 'Agente']
            );

            Role::create(
                ['name' => 'Usuario']
            );

            User::updateOrCreate(
                [
                    'email' => 'Administrador@pssucre.com',
                ],
                [
                    'name' => 'Administrador',
                    'email' => 'Administrador@pssucre.com',
                    'space' => 'Interno',
                    'type' => 'Super',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Super');

            User::updateOrCreate(
                [
                    'email' => 'administrador@unicordoba.edu.co',
                ],
                [
                    'name' => 'Administrador Unicordoba',
                    'email' => 'administrador@unicordoba.edu.co',
                    'space' => 'Externo',
                    'type' => 'Administrador',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Administrador');

            $externo = User::updateOrCreate(
                [
                    'email' => 'administrador@gobernacionsucre.edu.co',
                ],
                [
                    'name' => 'Administrador Gobernación Sucre',
                    'email' => 'administrador@gobernacionsucre.edu.co',
                    'space' => 'Externo',
                    'type' => 'Administrador',
                    'password' => Hash::make('password')
                ]
            )->assignRole('Administrador');

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}

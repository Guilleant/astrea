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
                ['id' => 1, 'nombre' => 'Alcaldía de Corozal', 'direccion' => 'Corozal', 'telefono' => '2840000', 'ciudad_id' => 1051,  'created_at' => date("Y-m-d H:i:s"), 'updated_at' => date("Y-m-d H:i:s"),],
            );
            DB::table('empresas')->insert($data);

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

            Role::create(
                ['name' => 'ProyectaSuelo']
            );

            Role::create(
                ['name' => 'RevisaSuelo']
            );

            Role::create(
                ['name' => 'ApruebaSuelo']
            );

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

            User::updateOrCreate(
                [
                    'email' => 'proyectasuelo@corozal.gov.co',
                ],
                [
                    'name' => 'Proyecta Certificado Suelo',
                    'email' => 'proyectasuelo@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('ProyectaSuelo');

            $externo = User::updateOrCreate(
                [
                    'email' => 'revisasuelo@corozal.gov.co',
                ],
                [
                    'name' => 'Revisa Suelo',
                    'email' => 'revisasuelo@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('RevisaSuelo');

            $externo = User::updateOrCreate(
                [
                    'email' => 'apruebasuelo@corozal.gov.co',
                ],
                [
                    'name' => 'Aprueba Suelo',
                    'email' => 'apruebasuelo@corozal.gov.co',
                    'space' => 'Externo',
                    'type' => 'Usuario',
                    'password' => Hash::make('password')
                ]
            )->assignRole('ApruebaSuelo');

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}

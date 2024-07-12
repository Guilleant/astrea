<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MovilidadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            Schema::disableForeignKeyConstraints();
            DB::table('movilidads')->truncate();

            $data = array(
                [
                    "id" => 1,
                    "inmueble_id" => 1,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Buen transporte",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 2,
                    "inmueble_id" => 1,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "3 gimnasios cerca",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 3,
                    "inmueble_id" => 1,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "2 restaurantes cerca",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 4,
                    "inmueble_id" => 1,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "1 parque cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 5,
                    "inmueble_id" => 2,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Transporte público cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 6,
                    "inmueble_id" => 2,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "2 gimnasios en la zona",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 7,
                    "inmueble_id" => 2,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "3 restaurantes a poca distancia",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 8,
                    "inmueble_id" => 2,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque grande cerca",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 9,
                    "inmueble_id" => 3,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Acceso a metro",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 10,
                    "inmueble_id" => 3,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "4 gimnasios en los alrededores",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 11,
                    "inmueble_id" => 3,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Varios restaurantes disponibles",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 12,
                    "inmueble_id" => 3,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque recreativo cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 13,
                    "inmueble_id" => 4,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Buena conexión de autobuses",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 14,
                    "inmueble_id" => 4,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "5 gimnasios en los alrededores",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 15,
                    "inmueble_id" => 4,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Restaurantes gourmet cercanos",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 16,
                    "inmueble_id" => 4,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque ecológico cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 17,
                    "inmueble_id" => 5,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Estación de tren cercana",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 18,
                    "inmueble_id" => 5,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "6 gimnasios en la zona",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 19,
                    "inmueble_id" => 5,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Restaurantes internacionales cercanos",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 20,
                    "inmueble_id" => 5,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque acuático cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 21,
                    "inmueble_id" => 6,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Red de autobuses eficiente",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 22,
                    "inmueble_id" => 6,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "Varios gimnasios disponibles",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 23,
                    "inmueble_id" => 6,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Zona con muchos restaurantes",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 24,
                    "inmueble_id" => 6,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque deportivo cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 25,
                    "inmueble_id" => 7,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Acceso rápido a la carretera",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 26,
                    "inmueble_id" => 7,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "2 gimnasios cercanos",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 27,
                    "inmueble_id" => 7,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Restaurantes familiares en la zona",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 28,
                    "inmueble_id" => 7,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque de aventuras cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 29,
                    "inmueble_id" => 8,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Estación de metro cercana",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 30,
                    "inmueble_id" => 8,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "3 gimnasios cercanos",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 31,
                    "inmueble_id" => 8,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Varias opciones de restaurantes",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 32,
                    "inmueble_id" => 8,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque temático cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 33,
                    "inmueble_id" => 9,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Buena conexión de trenes",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 34,
                    "inmueble_id" => 9,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "4 gimnasios en los alrededores",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 35,
                    "inmueble_id" => 9,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Restaurantes disponibles",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 36,
                    "inmueble_id" => 9,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque natural cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 37,
                    "inmueble_id" => 10,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Acceso a transporte público",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 38,
                    "inmueble_id" => 10,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "5 gimnasios en la zona",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 39,
                    "inmueble_id" => 10,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Varios restaurantes internacionales",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 40,
                    "inmueble_id" => 10,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque de atracciones cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 41,
                    "inmueble_id" => 11,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Red de autobuses cercana",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 42,
                    "inmueble_id" => 11,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "3 gimnasios en los alrededores",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 43,
                    "inmueble_id" => 11,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Restaurantes cerca",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 44,
                    "inmueble_id" => 11,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque ecológico cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 45,
                    "inmueble_id" => 12,
                    "tipomovilidad_id" => 1,
                    "descripcion" => "Transporte público accesible",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 46,
                    "inmueble_id" => 12,
                    "tipomovilidad_id" => 2,
                    "descripcion" => "4 gimnasios cercanos",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 47,
                    "inmueble_id" => 12,
                    "tipomovilidad_id" => 3,
                    "descripcion" => "Restaurantes variados en la zona",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
                [
                    "id" => 48,
                    "inmueble_id" => 12,
                    "tipomovilidad_id" => 4,
                    "descripcion" => "Parque recreativo cercano",
                    "ubicaciongps" => null,
                    "created_at" => null,
                    "updated_at" => null,
                    "deleted_at" => null
                ],
            );

            DB::table('movilidads')->insert($data);
        } catch (\Exception $e) {
            echo $e->getMessage();
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}

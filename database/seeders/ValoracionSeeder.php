<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ValoracionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            Schema::disableForeignKeyConstraints();
            DB::table('valoracions')->truncate();

            $data = array(
                [
                    "id" => 1,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Indice de emision de carbono bajo",
                    "valoracion" => 1200,
                    "habitacion_id" => 1,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 2,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Buen servicio incluido en la habitación",
                    "valoracion" => 4,
                    "habitacion_id" => 1,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 3,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Ubicada en zona muy segura y con buen flujo de policias",
                    "valoracion" => 4,
                    "habitacion_id" => 1,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 4,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Muy buena ubicación para conseguir transporte",
                    "valoracion" => 5,
                    "habitacion_id" => 1,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 5,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Bajo consumo de energía",
                    "valoracion" => 1000,
                    "habitacion_id" => 2,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 6,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Limpieza diaria",
                    "valoracion" => 5,
                    "habitacion_id" => 2,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 7,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Zona tranquila",
                    "valoracion" => 4,
                    "habitacion_id" => 2,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 8,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Acceso rápido a tiendas",
                    "valoracion" => 5,
                    "habitacion_id" => 2,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 9,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Ventanas con aislamiento térmico",
                    "valoracion" => 800,
                    "habitacion_id" => 3,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 10,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Internet de alta velocidad",
                    "valoracion" => 5,
                    "habitacion_id" => 3,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 11,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Cercanía a parques",
                    "valoracion" => 4,
                    "habitacion_id" => 3,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 12,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Fácil acceso a transporte público",
                    "valoracion" => 5,
                    "habitacion_id" => 3,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 13,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Sistema de reciclaje eficiente",
                    "valoracion" => 900,
                    "habitacion_id" => 4,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 14,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Servicio de lavandería",
                    "valoracion" => 4,
                    "habitacion_id" => 4,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 15,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Buena iluminación",
                    "valoracion" => 5,
                    "habitacion_id" => 4,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 16,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Cercanía a zonas comerciales",
                    "valoracion" => 5,
                    "habitacion_id" => 4,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 17,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Eficiencia en uso del agua",
                    "valoracion" => 1100,
                    "habitacion_id" => 5,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 18,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Atención 24/7",
                    "valoracion" => 5,
                    "habitacion_id" => 5,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 19,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Área segura",
                    "valoracion" => 4,
                    "habitacion_id" => 5,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 20,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Buena conexión a vías principales",
                    "valoracion" => 5,
                    "habitacion_id" => 5,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 21,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Aislamiento acústico",
                    "valoracion" => 1000,
                    "habitacion_id" => 6,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 22,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Gimnasio incluido",
                    "valoracion" => 5,
                    "habitacion_id" => 6,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 23,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Zona residencial",
                    "valoracion" => 4,
                    "habitacion_id" => 6,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 24,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Buena vista desde la habitación",
                    "valoracion" => 5,
                    "habitacion_id" => 6,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 25,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Energía solar",
                    "valoracion" => 1300,
                    "habitacion_id" => 7,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 26,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Piscina disponible",
                    "valoracion" => 5,
                    "habitacion_id" => 7,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 27,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Buena seguridad",
                    "valoracion" => 4,
                    "habitacion_id" => 7,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 28,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Proximidad a centros de salud",
                    "valoracion" => 5,
                    "habitacion_id" => 7,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 29,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Energía eficiente",
                    "valoracion" => 900,
                    "habitacion_id" => 8,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 30,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Cocina equipada",
                    "valoracion" => 5,
                    "habitacion_id" => 8,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 31,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Barrio tranquilo",
                    "valoracion" => 4,
                    "habitacion_id" => 8,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 32,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Cercanía a supermercados",
                    "valoracion" => 5,
                    "habitacion_id" => 8,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 33,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Mobiliario ecológico",
                    "valoracion" => 700,
                    "habitacion_id" => 9,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 34,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Atención al cliente excelente",
                    "valoracion" => 5,
                    "habitacion_id" => 9,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 35,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Vecindario amigable",
                    "valoracion" => 4,
                    "habitacion_id" => 9,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 36,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Acceso rápido a servicios médicos",
                    "valoracion" => 5,
                    "habitacion_id" => 9,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 37,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Iluminación LED",
                    "valoracion" => 600,
                    "habitacion_id" => 10,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 38,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Habitación amueblada",
                    "valoracion" => 5,
                    "habitacion_id" => 10,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 39,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Barrio con vigilancia",
                    "valoracion" => 4,
                    "habitacion_id" => 10,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 40,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Cerca de rutas de transporte",
                    "valoracion" => 5,
                    "habitacion_id" => 10,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 41,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Techos altos",
                    "valoracion" => 500,
                    "habitacion_id" => 11,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 42,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Servicio de limpieza semanal",
                    "valoracion" => 5,
                    "habitacion_id" => 11,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 43,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Buen entorno para familias",
                    "valoracion" => 4,
                    "habitacion_id" => 11,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 44,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Acceso a parques",
                    "valoracion" => 5,
                    "habitacion_id" => 11,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 45,
                    "tipovaloracion_id" => 1,
                    "descripcion" => "Materiales de construcción ecológicos",
                    "valoracion" => 1000,
                    "habitacion_id" => 12,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 46,
                    "tipovaloracion_id" => 2,
                    "descripcion" => "Amueblada con diseño moderno",
                    "valoracion" => 5,
                    "habitacion_id" => 12,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 47,
                    "tipovaloracion_id" => 3,
                    "descripcion" => "Cerca de escuelas",
                    "valoracion" => 4,
                    "habitacion_id" => 12,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ],
                [
                    "id" => 48,
                    "tipovaloracion_id" => 4,
                    "descripcion" => "Acceso a transporte público",
                    "valoracion" => 5,
                    "habitacion_id" => 12,
                    "created_at" => now(),
                    "updated_at" => now(),
                    "deleted_at" => null
                ]
            );

            DB::table('valoracions')->insert($data);
        } catch (\Exception $e) {
            echo $e->getMessage();
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}

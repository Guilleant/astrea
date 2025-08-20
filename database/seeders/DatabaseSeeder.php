<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Caracteristicasinmueblehabitacion;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call(BasicosSeeder::class);
        $this->call(RegionDptoMunicipioSeeder::class);
        $this->call([
            ActividadesPOTSeeder::class,
            AreasSeeder::class,
            CuadroUsosSeeder::class,
            DestinosSeeder::class,
            FichasSeeder::class,
            PrediosSeeder::class,
            TratamientosSeeder::class,
            TipoSolicitudsSeeder::class,
            DocumentosSeeder::class,
            TipoIdentificacionsSeeder::class,
            DocumentosTipoSolicitudsSeeder::class,
            SectorsSeeder::class,
            DocumentosTipoSolicitudsSeeder::class,
        ]);

        // \App\Models\Resena::factory(30)->create();
    }
}

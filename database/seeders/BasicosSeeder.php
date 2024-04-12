<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
                ['id' => 1, 'nombre' => 'Rent to Rent', 'descripcion' => 'Arrendar para arrendar'],
                ['id' => 2, 'nombre' => 'Buy to Rent', 'descripcion' => 'Comprar, modificar para arrendar'],
                ['id' => 3, 'nombre' => 'Buy to Sell', 'descripcion' => 'Comprar, adecuar y vender'],
                ['id' => 4, 'nombre' => 'Remodel to Rent', 'descripcion' => 'Remodelar para que el propietario arriende'],
            );
            DB::table('servicios')->insert($data);


            DB::commit();
            Schema::enableForeignKeyConstraints();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }
}

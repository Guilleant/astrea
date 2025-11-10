<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class   PermissionsSeeder extends Seeder
{
        public function run(): void
        {
                $tabla1 = "permissions";
                $tabla2 = "role_has_permissions";

                Schema::disableForeignKeyConstraints();

                DB::table($tabla2)->truncate();
                DB::table($tabla1)->truncate();

                $roles = Role::all();

                Permission::updateOrCreate([
                        'name' => 'admin.dashboard',
                        'description' => 'Dashboard',
                        'for' => 'Dashboard'
                ])->syncRoles($roles);

                Permission::updateOrCreate([
                        'name' => 'permisos.roles.index',
                        'description' => 'Listado de Roles',
                        'for' => 'Roles'
                ])->syncRoles(['Administrador']);

                Schema::enableForeignKeyConstraints();
        }
}

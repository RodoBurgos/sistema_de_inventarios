<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Rol administrador
        $adminRole = Role::firstOrCreate(['name' => 'ADMINISTRADOR']);

        // Asignar todos los permisos existentes
        $permissions = Permission::all();
        $adminRole->syncPermissions($permissions);
    }
}

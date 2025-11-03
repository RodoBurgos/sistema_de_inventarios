<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // LLama a los Seeder categorías, sucursales
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            SucursaleSeeder::class,
            CategoriaSeeder::class,
            ProductoSeeder::class,
            ProveedoreSeeder::class
        ]);

        // Crear usuario administrador y asigna el rol
        User::create([
            'nombre' => 'Rodolfo',
            'apellido' => 'Burgos',
            'direccion' => 'Pasaje Mendoza Nº 955',
            'email' => 'admin@gmail.com',
            'celular' => '3875100200',
            'sexo' => 'MASCULINO',
            'password' => Hash::make('12345678')
        ])->assignRole('ADMINISTRADOR');
    }
}

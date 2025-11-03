<?php

namespace Database\Seeders;

use App\Models\Sucursale;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SucursaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Usamos el factory que creamos
        Sucursale::factory()->count(10)->create();
    }
}

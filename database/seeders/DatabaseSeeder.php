<?php

namespace Database\Seeders;

use App\Models\Bike;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // Crear un usuario administrador específico
    User::factory()->create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'role' => 'admin',
    ]);

    // Generar 50 productos falsos usando ProductFactory
    // Product::factory(50)->create();
}
}

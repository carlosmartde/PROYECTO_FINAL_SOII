<?php

namespace Database\Seeders;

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
        // Ejecutar seeders de datos base
        $this->call([
            RoleSeeder::class,
            SecurityQuestionSeeder::class,
            CategorySeeder::class,
        ]);

        // Crear usuario de prueba
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@agenda.local',
            'password' => bcrypt('password123'),
            'role_id' => 1,
            'status' => 'activo',
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@agenda.local',
            'password' => bcrypt('password123'),
            'role_id' => 2,
            'status' => 'activo',
        ]);
    }
}

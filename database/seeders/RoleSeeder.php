<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => 'Administrador',
            'description' => 'Acceso total al sistema',
        ]);

        Role::create([
            'name' => 'Usuario estándar',
            'description' => 'Acceso limitado para gestionar solo sus contactos',
        ]);
    }
}

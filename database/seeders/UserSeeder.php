<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario administrador
        $admin = User::create([
            'name' => 'Administrador del Sistema',
            'email' => 'admin@proyecto.com',
            'password' => Hash::make('password'),
        ]);

        // Asignar rol de administrador
        $admin->assignRole('Administrador');

        // Crear usuario editor
        $editor = User::create([
            'name' => 'Editor',
            'email' => 'editor@proyecto.com',
            'password' => Hash::make('password'),
        ]);

        // Asignar rol de editor
        $editor->assignRole('Editor');

        // Crear usuario consultor
        $consultor = User::create([
            'name' => 'Consultor',
            'email' => 'consultor@proyecto.com',
            'password' => Hash::make('password'),
        ]);

        // Asignar rol de consultor
        $consultor->assignRole('Consultor');
    }
}
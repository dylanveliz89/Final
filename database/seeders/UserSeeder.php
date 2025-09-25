<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Crear un usuario administrador
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);
        
        // Asignar rol de administrador
        $adminRole = Role::where('name', 'Administrador')->first();
        $admin->assignRole($adminRole);
        
        // Crear un usuario editor
        $editor = User::create([
            'name' => 'Editor',
            'email' => 'editor@example.com',
            'password' => Hash::make('password'),
        ]);
        
        // Asignar rol de editor
        $editorRole = Role::where('name', 'Editor')->first();
        $editor->assignRole($editorRole);
        
        // Crear un usuario consultor
        $consultor = User::create([
            'name' => 'Consultor',
            'email' => 'consultor@example.com',
            'password' => Hash::make('password'),
        ]);
        
        // Asignar rol de consultor
        $consultorRole = Role::where('name', 'Consultor')->first();
        $consultor->assignRole($consultorRole);
    }
}

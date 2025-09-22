<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminUserSeeder extends Seeder
{
    /**
     * SEEDER: Crear usuarios y roles iniciales
     * 
     * PROPÓSITO: Poblar la base de datos con datos iniciales para poder probar el sistema
     * 
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. CREAR PERMISOS BÁSICOS
        $permissions = [
            'view_dashboard',
            'manage_users',
            'create_users',
            'edit_users',
            'delete_users',
            'view_users',
            'manage_roles',
            'view_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. CREAR ROLES
        $adminRole = Role::firstOrCreate(['name' => 'Administrador']);
        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $viewerRole = Role::firstOrCreate(['name' => 'Visualizador']);

        // 3. ASIGNAR PERMISOS A ROLES
        // Administrador: Todos los permisos
        $adminRole->syncPermissions($permissions);
        
        // Editor: Puede ver y editar usuarios, pero no eliminar
        $editorRole->syncPermissions([
            'view_dashboard',
            'view_users',
            'create_users',
            'edit_users',
            'view_reports'
        ]);
        
        // Visualizador: Solo puede ver
        $viewerRole->syncPermissions([
            'view_dashboard',
            'view_users',
            'view_reports'
        ]);

        // 4. CREAR USUARIO ADMINISTRADOR
        $admin = User::firstOrCreate(
            ['email' => 'admin@proyecto.com'],
            [
                'name' => 'Administrador del Sistema',
                'password' => Hash::make('123456'), // Contraseña simple para pruebas
            ]
        );
        $admin->assignRole('Administrador');

        // 5. CREAR USUARIO EDITOR
        $editor = User::firstOrCreate(
            ['email' => 'editor@proyecto.com'],
            [
                'name' => 'Editor del Sistema',
                'password' => Hash::make('123456'),
            ]
        );
        $editor->assignRole('Editor');

        // 6. CREAR USUARIO VISUALIZADOR
        $viewer = User::firstOrCreate(
            ['email' => 'viewer@proyecto.com'],
            [
                'name' => 'Visualizador del Sistema',
                'password' => Hash::make('123456'),
            ]
        );
        $viewer->assignRole('Visualizador');

        // 7. CREAR TU USUARIO PERSONAL
        $dylan = User::firstOrCreate(
            ['email' => 'dylan@proyecto.com'],
            [
                'name' => 'Dylan Veliz',
                'password' => Hash::make('proyecto2025'), // Tu contraseña personal
            ]
        );
        $dylan->assignRole('Administrador');

        echo "✅ Usuarios creados exitosamente:\n";
        echo "📧 admin@proyecto.com (contraseña: 123456)\n";
        echo "📧 editor@proyecto.com (contraseña: 123456)\n";
        echo "📧 viewer@proyecto.com (contraseña: 123456)\n";
        echo "📧 dylan@proyecto.com (contraseña: proyecto2025)\n";
    }
}

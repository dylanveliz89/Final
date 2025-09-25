<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesPermissionsSeeder extends Seeder
{
    /**
     * Crear roles y permisos básicos.
     */
    public function run()
    {
        // Limpiar caché de roles y permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos básicos
        $permissions = [
            // Permisos para usuarios
            'ver_usuarios',
            'crear_usuarios',
            'editar_usuarios',
            'eliminar_usuarios',
            
            // Permisos para roles
            'ver_roles',
            'crear_roles',
            'editar_roles',
            'eliminar_roles',
            
            // Permisos para permisos
            'ver_permisos',
            'asignar_permisos'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Crear roles y asignar permisos

        // 1. ROL ADMINISTRADOR - tiene todos los permisos
        $adminRole = Role::create(['name' => 'Admin']);
        $adminRole->givePermissionTo(Permission::all());

        // 2. ROL CONSULTOR - solo puede ver información
        $consultorRole = Role::create(['name' => 'Consultor']);
        $consultorRole->givePermissionTo([
            'ver_usuarios',
            'ver_roles',
            'ver_permisos'
        ]);

        // 3. ROL EDITOR - puede ver y editar, pero no crear ni eliminar
        $editorRole = Role::create(['name' => 'Editor']);
        $editorRole->givePermissionTo([
            'ver_usuarios',
            'editar_usuarios',
            'ver_roles',
            'editar_roles',
            'ver_permisos'
        ]);

        // Crear usuario administrador predeterminado
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@ejemplo.com',
            'password' => Hash::make('123456'),
        ]);
        $admin->assignRole('Admin');

        // Crear usuario consultor de ejemplo
        $consultor = User::create([
            'name' => 'Consultor',
            'email' => 'consultor@ejemplo.com',
            'password' => Hash::make('123456'),
        ]);
        $consultor->assignRole('Consultor');

        // Crear usuario editor de ejemplo
        $editor = User::create([
            'name' => 'Editor',
            'email' => 'editor@ejemplo.com',
            'password' => Hash::make('123456'),
        ]);
        $editor->assignRole('Editor');
    }
}
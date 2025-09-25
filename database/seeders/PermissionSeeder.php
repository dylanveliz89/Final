<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos para usuarios
        Permission::create(['name' => 'ver_usuarios']);
        Permission::create(['name' => 'crear_usuarios']);
        Permission::create(['name' => 'editar_usuarios']);
        Permission::create(['name' => 'eliminar_usuarios']);

        // Crear permisos para roles
        Permission::create(['name' => 'ver_roles']);
        Permission::create(['name' => 'crear_roles']);
        Permission::create(['name' => 'editar_roles']);
        Permission::create(['name' => 'eliminar_roles']);

        // Crear rol de administrador
        $adminRole = Role::create(['name' => 'Administrador']);
        // Asignar todos los permisos al administrador
        $adminRole->givePermissionTo(Permission::all());

        // Crear rol de editor
        $editorRole = Role::create(['name' => 'Editor']);
        $editorRole->givePermissionTo(['ver_usuarios', 'editar_usuarios', 'ver_roles']);

        // Crear rol de consultor
        $consultorRole = Role::create(['name' => 'Consultor']);
        $consultorRole->givePermissionTo(['ver_usuarios', 'ver_roles']);

        // Asignar rol de administrador al usuario 1 (asumiendo que existe)
        if ($user = User::find(1)) {
            $user->assignRole('Administrador');
        }
    }
}
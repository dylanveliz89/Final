<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Limpiar tablas antes de volver a poblar
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Permission::truncate();
        Role::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        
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
        
        // Crear roles
        $adminRole = Role::create(['name' => 'Administrador']);
        $editorRole = Role::create(['name' => 'Editor']);
        $consultorRole = Role::create(['name' => 'Consultor']);
        
        // Asignar permisos al rol administrador
        $adminRole->givePermissionTo(Permission::all());
        
        // Asignar permisos al rol editor
        $editorRole->givePermissionTo(['ver_usuarios', 'editar_usuarios', 'ver_roles']);
        
        // Asignar permisos al rol consultor
        $consultorRole->givePermissionTo(['ver_usuarios', 'ver_roles']);
    }
}
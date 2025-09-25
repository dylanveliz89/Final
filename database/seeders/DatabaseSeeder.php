<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Ejecutamos nuestro seeder de roles y permisos
        $this->call(PermissionSeeder::class);
        
        // Ejecutamos nuestro seeder de usuarios
        $this->call(UserSeeder::class);
    }
}

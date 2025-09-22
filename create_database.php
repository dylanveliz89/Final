<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

try {
    // Intentar crear la base de datos
    DB::statement('CREATE DATABASE IF NOT EXISTS proyecto_final_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    echo "Base de datos creada exitosamente\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Por favor, crea manualmente la base de datos 'proyecto_final_db' en MySQL\n";
}
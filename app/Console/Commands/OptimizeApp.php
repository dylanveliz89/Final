<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class OptimizeApp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:optimize';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimiza la aplicación para mejor rendimiento';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Iniciando optimización de la aplicación...');
        
        // Limpiamos cachés existentes primero
        $this->info('Limpiando cachés anteriores...');
        Artisan::call('optimize:clear');
        $this->info('Cachés anteriores limpiados.');
        
        // Cachear configuración
        $this->info('Cacheando configuración...');
        Artisan::call('config:cache');
        $this->info('Configuración cacheada.');
        
        // Cachear rutas
        $this->info('Cacheando rutas...');
        Artisan::call('route:cache');
        $this->info('Rutas cacheadas.');
        
        // Cachear vistas
        $this->info('Cacheando vistas...');
        Artisan::call('view:cache');
        $this->info('Vistas cacheadas.');
        
        // Optimizar autoloader
        $this->info('Optimizando autoloader...');
        exec('composer install --optimize-autoloader --no-dev');
        $this->info('Autoloader optimizado.');
        
        $this->info('¡Optimización completada! La aplicación debería ejecutarse más rápido ahora.');
        
        return 0;
    }
}
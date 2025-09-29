@echo off
echo Iniciando servidor Laravel optimizado...

:: Guardar el .env original si no existe respaldo
if not exist .env.original (
    echo Respaldando archivo .env original...
    copy .env .env.original
)

:: Usar la configuración optimizada
echo Aplicando configuración optimizada...
copy .env.optimized .env

:: Limpiar y reconstruir caché
echo Optimizando la aplicación...
php artisan optimize

:: Iniciar el servidor
echo Iniciando servidor en http://localhost:8000
php artisan serve

:: Restaurar .env original al terminar
echo Restaurando configuración original...
copy .env.original .env
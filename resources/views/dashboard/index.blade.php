@extends('layouts.app')

@section('title', 'Dashboard - Sistema Web')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12 mb-4">
            <h2>Dashboard</h2>
            <p>Bienvenido, {{ $user->name }}. Este es tu panel de control.</p>
        </div>
    </div>
    
    <!-- Tarjetas de estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="card-title h1">{{ $stats['total_users'] }}</h2>
                            <p class="card-text">Usuarios Totales</p>
                        </div>
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="card-title h1">{{ $stats['total_roles'] }}</h2>
                            <p class="card-text">Roles Activos</p>
                        </div>
                        <i class="fas fa-user-shield fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="card-title h1">{{ $stats['total_permissions'] }}</h2>
                            <p class="card-text">Permisos</p>
                        </div>
                        <i class="fas fa-key fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="card-title h1" id="currentTime">{{ date('H:i') }}</h2>
                            <p class="card-text">Hora Actual</p>
                        </div>
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Panel de acciones rápidas -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Acciones Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @can('crear_usuarios')
                        <a href="{{ route('users.create') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Crear Usuario
                        </a>
                        @endcan
                        
                        @can('ver_usuarios')
                        <a href="{{ route('users.index') }}" class="btn btn-info">
                            <i class="fas fa-list"></i> Ver Usuarios
                        </a>
                        @endcan
                        
                        @can('ver_roles')
                        <a href="{{ route('roles.index') }}" class="btn btn-success">
                            <i class="fas fa-cogs"></i> Gestionar Roles
                        </a>
                        @endcan
                        
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-sync-alt"></i> Actualizar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información del usuario -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">Información del Usuario</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Nombre:</strong>
                            <span>{{ $user->name }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Email:</strong>
                            <span>{{ $user->email }}</span>
                        </li>
                        <li class="list-group-item">
                            <strong>Roles:</strong>
                            <div class="mt-2">
                                @foreach($user->roles as $role)
                                    <span class="badge bg-primary me-1">{{ $role->name }}</span>
                                @endforeach
                            </div>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Último acceso:</strong>
                            <span>{{ now()->format('d/m/Y H:i') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Auto-actualizar la hora cada minuto
setInterval(function() {
    const now = new Date();
    const timeElement = document.getElementById('currentTime');
    if (timeElement) {
        timeElement.textContent = now.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }
}, 60000);
</script>
@endsection
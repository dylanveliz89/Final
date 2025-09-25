@extends('layouts.app_new')

@section('title', 'Dashboard - Sistema Web')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h2>Panel de Control</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Usuarios -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h2 class="mb-0">{{ $stats['usuarios'] }}</h2>
                    </div>
                    <h5 class="card-title">Usuarios Totales</h5>
                </div>
            </div>
        </div>

        <!-- Roles -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="bg-info text-white rounded-circle p-3 me-3">
                            <i class="fas fa-user-shield fa-2x"></i>
                        </div>
                        <h2 class="mb-0">{{ $stats['roles'] }}</h2>
                    </div>
                    <h5 class="card-title">Roles Activos</h5>
                </div>
            </div>
        </div>

        <!-- Permisos -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="bg-success text-white rounded-circle p-3 me-3">
                            <i class="fas fa-key fa-2x"></i>
                        </div>
                        <h2 class="mb-0">{{ $stats['permisos'] }}</h2>
                    </div>
                    <h5 class="card-title">Permisos</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Hora Actual -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="bg-warning text-white rounded-circle p-3 me-3">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                        <h2 class="mb-0">{{ $stats['hora_actual'] }}</h2>
                    </div>
                    <h5 class="card-title">Hora Actual</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4>Acciones Rápidas</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('users.create') }}" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-user-plus fa-lg mb-2"></i><br>
                                Crear Usuario
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('users.index') }}" class="btn btn-info w-100 py-3">
                                <i class="fas fa-users fa-lg mb-2"></i><br>
                                Ver Usuarios
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="{{ route('roles.create') }}" class="btn btn-success w-100 py-3">
                                <i class="fas fa-user-shield fa-lg mb-2"></i><br>
                                Gestionar Roles
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="#" class="btn btn-secondary w-100 py-3">
                                <i class="fas fa-sync fa-lg mb-2"></i><br>
                                Actualizar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4>Información del Usuario</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Nombre:</strong>
                        <p class="mb-2">{{ $user->name }}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Email:</strong>
                        <p class="mb-2">{{ $user->email }}</p>
                    </div>
                    <div class="mb-3">
                        <strong>Roles:</strong>
                        <p>
                            @foreach($user->roles as $role)
                                <span class="badge bg-primary">{{ $role->name }}</span>
                            @endforeach
                        </p>
                    </div>
                    <div class="mb-3">
                        <strong>Último acceso:</strong>
                        <p class="mb-0">{{ $stats['fecha_actual'] }} {{ $stats['hora_actual'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
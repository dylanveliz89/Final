@extends('layouts.app')

@section('title', 'Dashboard - Sistema Web')

@section('body-class', 'dashboard-page')

@section('content')
<!-- Navegación superior -->
<nav class="dashboard-navbar">
    <div class="navbar-container">
        <!-- Logo y título -->
        <div class="navbar-brand">
            <img src="{{ asset('Logo_Macro.png') }}" alt="Logo" class="navbar-logo">
            <span class="navbar-title">SYSCUBE / GRUPO MACRO</span>
        </div>
        
        <!-- Menú usuario -->
        <div class="navbar-user">
            <div class="user-info">
                <span class="user-name">{{ $user->name }}</span>
                <div class="user-roles">
                    @foreach($user->roles as $role)
                        <span class="role-badge">{{ $role->name }}</span>
                    @endforeach
                </div>
            </div>
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-dropdown">
                <button class="dropdown-toggle" onclick="toggleUserMenu()">
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="userDropdown">
                    <a href="{{ route('profile') }}" class="dropdown-item">
                        <i class="fas fa-user"></i>
                        Mi Perfil
                    </a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('logout') }}" class="dropdown-form">
                        @csrf
                        <button type="submit" class="dropdown-item logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Contenido principal del dashboard -->
<div class="dashboard-container">
    <!-- Sidebar de navegación -->
    <aside class="dashboard-sidebar">
        <div class="sidebar-header">
            <h3>Panel de Control</h3>
        </div>
        
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="nav-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            @can('view_users')
            <a href="#" class="nav-item" onclick="openUsersModal()">
                <i class="fas fa-users"></i>
                <span>Usuarios</span>
            </a>
            @endcan
            
            @can('manage_roles')
            <a href="#" class="nav-item">
                <i class="fas fa-user-shield"></i>
                <span>Roles y Permisos</span>
            </a>
            @endcan
            
            @can('view_reports')
            <a href="#" class="nav-item">
                <i class="fas fa-chart-bar"></i>
                <span>Reportes</span>
            </a>
            @endcan
            
            <a href="{{ route('profile') }}" class="nav-item">
                <i class="fas fa-user-cog"></i>
                <span>Mi Perfil</span>
            </a>
        </nav>
    </aside>

    <!-- Área de contenido principal -->
    <main class="dashboard-main">
        <!-- Tarjetas de estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['total_users'] }}</div>
                    <div class="stat-label">Usuarios Totales</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['total_roles'] }}</div>
                    <div class="stat-label">Roles Activos</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-key"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ $stats['total_permissions'] }}</div>
                    <div class="stat-label">Permisos</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">{{ date('H:i') }}</div>
                    <div class="stat-label">Hora Actual</div>
                </div>
            </div>
        </div>

        <!-- Panel de acciones rápidas -->
        <div class="dashboard-widgets">
            <div class="widget">
                <div class="widget-header">
                    <h4>Acciones Rápidas</h4>
                </div>
                <div class="widget-content">
                    <div class="quick-actions">
                        @can('create_users')
                        <button class="quick-action-btn" onclick="openUsersModal()">
                            <i class="fas fa-user-plus"></i>
                            <span>Crear Usuario</span>
                        </button>
                        @endcan
                        
                        @can('view_users')
                        <button class="quick-action-btn" onclick="openUsersModal()">
                            <i class="fas fa-list"></i>
                            <span>Ver Usuarios</span>
                        </button>
                        @endcan
                        
                        @can('manage_roles')
                        <button class="quick-action-btn">
                            <i class="fas fa-cogs"></i>
                            <span>Gestionar Roles</span>
                        </button>
                        @endcan
                        
                        <button class="quick-action-btn" onclick="refreshStats()">
                            <i class="fas fa-sync-alt"></i>
                            <span>Actualizar</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="widget">
                <div class="widget-header">
                    <h4>Información del Usuario</h4>
                </div>
                <div class="widget-content">
                    <div class="user-details">
                        <div class="detail-item">
                            <strong>Nombre:</strong>
                            <span>{{ $user->name }}</span>
                        </div>
                        <div class="detail-item">
                            <strong>Email:</strong>
                            <span>{{ $user->email }}</span>
                        </div>
                        <div class="detail-item">
                            <strong>Roles:</strong>
                            <div class="roles-list">
                                @foreach($user->roles as $role)
                                    <span class="role-tag">{{ $role->name }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="detail-item">
                            <strong>Último acceso:</strong>
                            <span>{{ now()->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal placeholder para CRUD de usuarios (lo crearemos después) -->
<div id="usersModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Gestión de Usuarios</h3>
            <button class="modal-close" onclick="closeUsersModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p>Modal del CRUD de usuarios se implementará en el siguiente paso...</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
/**
 * FUNCIONES DEL DASHBOARD
 * ======================
 */

// Toggle del menú de usuario
function toggleUserMenu() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('show');
}

// Cerrar dropdown al hacer clic fuera
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('userDropdown');
    const toggle = document.querySelector('.dropdown-toggle');
    
    if (!toggle.contains(event.target) && !dropdown.contains(event.target)) {
        dropdown.classList.remove('show');
    }
});

// Abrir modal de usuarios (placeholder)
function openUsersModal() {
    document.getElementById('usersModal').style.display = 'flex';
}

// Cerrar modal de usuarios
function closeUsersModal() {
    document.getElementById('usersModal').style.display = 'none';
}

// Actualizar estadísticas
function refreshStats() {
    // Aquí se implementaría la lógica para actualizar las estadísticas
    createNotification('Estadísticas actualizadas', 'success');
}

// Auto-actualizar la hora cada minuto
setInterval(function() {
    const now = new Date();
    const timeElement = document.querySelector('.stat-card:last-child .stat-number');
    if (timeElement) {
        timeElement.textContent = now.toLocaleTimeString('es-ES', {
            hour: '2-digit',
            minute: '2-digit'
        });
    }
}, 60000);
</script>
@endsection
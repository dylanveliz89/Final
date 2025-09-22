@extends('layouts.app')

@section('title', 'Iniciar Sesión - Sistema Web')

@section('body-class', 'login-page')

@section('content')
<div class="login-container">
    <div class="login-card">
        <!-- Logo y título del sistema -->
        <div class="login-header">
            <div class="logo-container">
                <img src="{{ asset('logo macro.png') }}" alt="Logo Sistema" class="logo">
            </div>
            <h1 class="system-title">SYSCUBE / GRUPO MACRO</h1>
            <p class="login-subtitle">Para acceder favor ingresar su email y contraseña</p>
        </div>

        <!-- Formulario de login -->
        <form method="POST" action="{{ route('login.post') }}" class="login-form">
            @csrf
            
            <!-- Campo Email -->
            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope"></i>
                    Email
                </label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-input @error('email') error @enderror" 
                    value="{{ old('email') }}" 
                    placeholder="tu@email.com"
                    required
                    autocomplete="email"
                    autofocus
                >
                @error('email')
                    <span class="error-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Campo Contraseña -->
            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock"></i>
                    Contraseña
                </label>
                <div class="password-input-container">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input @error('password') error @enderror" 
                        placeholder="Tu contraseña"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye" id="password-toggle-icon"></i>
                    </button>
                </div>
                @error('password')
                    <span class="error-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Recordar sesión -->
            <div class="form-group remember-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" class="checkbox-input">
                    <span class="checkbox-custom"></span>
                    Recordar mi sesión
                </label>
            </div>

            <!-- Mensajes de error generales -->
            @error('login')
                <div class="login-error">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </div>
            @enderror

            <!-- Botón de login -->
            <button type="submit" class="login-button">
                <i class="fas fa-sign-in-alt"></i>
                Iniciar Sesión
            </button>
        </form>

        <!-- Footer -->
        <div class="login-footer">
            <p>&copy; {{ date('Y') }} Desarrollo Web - Proyecto Final</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
/**
 * Función para mostrar/ocultar contraseña
 * EXPLICACIÓN: Esta función permite al usuario ver su contraseña mientras la escribe
 */
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('password-toggle-icon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.className = 'fas fa-eye-slash';
    } else {
        passwordInput.type = 'password';
        toggleIcon.className = 'fas fa-eye';
    }
}

/**
 * Auto-focus en el primer campo con error
 * EXPLICACIÓN: Si hay errores, enfocar automáticamente el campo problemático
 */
document.addEventListener('DOMContentLoaded', function() {
    const errorInput = document.querySelector('.form-input.error');
    if (errorInput) {
        errorInput.focus();
    }
    
    // Verificar que la imagen de fondo se carga correctamente
    console.log('Verificando fondo de la página de login...');
    console.log('Ruta de la imagen esperada: {{ asset("images/fondo1.png") }}');
});
</script>

<!-- Script para verificar carga de imagen de fondo -->
<script src="{{ asset('js/check-background.js') }}"></script>
@endsection
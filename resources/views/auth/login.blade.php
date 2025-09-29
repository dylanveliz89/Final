@extends('layouts.auth')

@section('title', 'Iniciar Sesión - Sistema Web')

@section('content')
<div class="login-container">
    <div class="login-card">
        <!-- Logo y título del sistema -->
        <div class="login-header">
            <div class="text-center mb-3">
                <img src="{{ asset('Logo_Macro.png') }}" alt="Logo Macro" class="img-fluid" style="max-height: 120px;">
            </div>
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
                    class="form-control @error('email') is-invalid @enderror" 
                    value="{{ old('email') }}" 
                    placeholder="tu@email.com"
                    required
                    autocomplete="email"
                    autofocus
                >
                @error('email')
                    <div class="invalid-feedback">
                        <i class="fas fa-exclamation-triangle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Campo Contraseña -->
            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock"></i>
                    Contraseña
                </label>
                <div class="input-group">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        placeholder="Tu contraseña"
                        required
                        autocomplete="current-password"
                    >
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                        <i class="fas fa-eye" id="password-toggle-icon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback">
                        <i class="fas fa-exclamation-triangle"></i>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Recordar sesión -->
            <div class="form-check mb-3">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">
                    Recordar mi sesión
                </label>
            </div>

            <!-- Mensajes de error generales -->
            @error('login')
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </div>
            @enderror

            <!-- Botón de login -->
            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar Sesión
                </button>
            </div>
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
 * Auto-focus en el primer campo con error y aplicar fondo
 */
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus en campos con error
    const errorInput = document.querySelector('.is-invalid');
    if (errorInput) {
        errorInput.focus();
    }
    
    // Aplicar fondo de pantalla
    document.body.style.backgroundImage = "url('{{ asset('images/FONDO.png') }}')";
    document.body.style.backgroundSize = "cover";
    document.body.style.backgroundPosition = "center center";
    document.body.style.backgroundRepeat = "no-repeat";
    document.body.style.backgroundAttachment = "fixed";
});
</script>
@endsection
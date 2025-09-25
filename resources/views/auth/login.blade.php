@extends('layouts.app')

@section('title', 'Iniciar Sesión - Sistema Web')

@section('content')
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h2 class="mb-0">SYSCUBE / GRUPO MACRO</h2>
                    <p class="mb-0 small">Para acceder favor ingresar su email y contraseña</p>
                </div>
                
                <div class="card-body p-4">
                    <!-- Formulario de login -->
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        
                        <!-- Campo Email -->
                        <div class="mb-3">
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
                        <div class="mb-3">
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
                                @error('password')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Recordar sesión -->
                        <div class="mb-3 form-check">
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
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i>
                                Iniciar Sesión
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer text-center text-muted py-3">
                    &copy; {{ date('Y') }} Desarrollo Web - Proyecto Final
                </div>
            </div>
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
 * Auto-focus en el primer campo con error
 */
document.addEventListener('DOMContentLoaded', function() {
    const errorInput = document.querySelector('.is-invalid');
    if (errorInput) {
        errorInput.focus();
    }
});
</script>
@endsection
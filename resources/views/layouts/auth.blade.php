<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema Web - Proyecto Final')</title>
    
    <!-- Bootstrap CSS (cargado con prioridad) -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></noscript>
    
    <!-- Precargar imagen de fondo -->
    <link rel="preload" href="{{ asset('images/FONDO.png') }}" as="image">
    <link rel="preload" href="{{ asset('Logo_Macro.png') }}" as="image">
    
    <!-- Fonts (cargado de forma asíncrona) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    
    <!-- Icons (solo los necesarios para login) -->
    <style>
        @font-face {
            font-family: 'FontAwesome';
            font-display: swap;
            src: url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-solid-900.woff2') format('woff2');
        }
        .fas {
            font-family: 'FontAwesome';
            font-weight: 900;
        }
        .fa-envelope:before {content: "\f0e0";}
        .fa-lock:before {content: "\f023";}
        .fa-eye:before {content: "\f06e";}
        .fa-eye-slash:before {content: "\f070";}
        .fa-sign-in-alt:before {content: "\f2f6";}
        .fa-exclamation-triangle:before {content: "\f071";}
        .fa-exclamation-circle:before {content: "\f06a";}
    </style>
    
    <!-- Estilos críticos incrustados para renderizado inicial -->
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        
        /* Estilos para la página de login */
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 2;
        }
        
        .login-card {
            width: 100%;
            max-width: 420px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            padding: 30px;
            margin: 0 auto;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .login-subtitle {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .login-form .form-group {
            margin-bottom: 20px;
        }
        
        .login-form .form-label {
            font-weight: 600;
            color: #34495e;
            display: block;
            margin-bottom: 8px;
        }
        
        .login-form .form-control {
            height: 45px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        
        .login-form .btn-primary {
            height: 45px;
            font-weight: 600;
            background-color: #035096;
            border-color: #035096;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 25px;
            color: #95a5a6;
            font-size: 13px;
        }
        
        .login-form .fas {
            margin-right: 5px;
        }
    </style>
    
    <!-- CSS no crítico (cargado de forma asíncrona) -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" media="print" onload="this.media='all'">
</head>
<body>
    <!-- Contenido principal -->
    <main>
        @yield('content')
    </main>
    
    <!-- Scripts mínimos necesarios -->
    <script>
        // Establecer fondo de pantalla inmediatamente
        document.addEventListener('DOMContentLoaded', function() {
            document.body.style.backgroundImage = "url('{{ asset('images/FONDO.png') }}')";
            document.body.style.backgroundSize = "cover";
            document.body.style.backgroundPosition = "center center";
            document.body.style.backgroundRepeat = "no-repeat";
            document.body.style.backgroundAttachment = "fixed";
            
            // Auto-focus en campos con error
            const errorInput = document.querySelector('.is-invalid');
            if (errorInput) {
                errorInput.focus();
            }
        });
        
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
    </script>
    
    <!-- Bootstrap JavaScript (cargado al final y de forma asíncrona) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" async defer></script>
    
    @yield('scripts')
</body>
</html>
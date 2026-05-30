<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #3B82F6;
            --secondary: #6B7280;
            --danger: #EF4444;
            --success: #10B981;
            --warning: #F59E0B;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: background-color 0.3s, color 0.3s;
        }
        
        body.light-mode {
            background-color: #F9FAFB;
            color: #111827;
        }
        
        body.dark-mode {
            background-color: #1F2937;
            color: #F3F4F6;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary) 0%, #1E40AF 100%);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .sidebar {
            background-color: white;
            border-right: 1px solid #E5E7EB;
            min-height: 100vh;
            padding: 1.5rem 0;
            position: sticky;
            top: 0;
        }
        
        .dark-mode .sidebar {
            background-color: #111827;
            border-right-color: #374151;
        }
        
        .sidebar .nav-link {
            color: #4B5563;
            padding: 0.75rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: var(--primary);
            background-color: #F3F4F6;
            border-left-color: var(--primary);
        }
        
        .dark-mode .sidebar .nav-link {
            color: #9CA3AF;
        }
        
        .dark-mode .sidebar .nav-link:hover,
        .dark-mode .sidebar .nav-link.active {
            background-color: #1F2937;
        }
        
        .main-content {
            padding: 2rem 1rem;
        }
        
        .card {
            border: 1px solid #E5E7EB;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .dark-mode .card {
            background-color: #111827;
            border-color: #374151;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: #1E40AF;
        }
        
        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                left: -250px;
                width: 250px;
                min-height: 100%;
                z-index: 1000;
                transition: left 0.3s;
            }
            
            .sidebar.show {
                left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="light-mode">
    @if (auth()->check())
        <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                    <i class="bi bi-contact2 me-2"></i>{{ config('app.name') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item">
                            <button class="btn btn-light btn-sm me-2" id="themeToggle" title="Cambiar tema">
                                <i class="bi bi-moon-fill"></i>
                            </button>
                        </li>
                        <li class="nav-item d-flex align-items-center me-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-box-arrow-right me-1"></i>Cerrar sesión
                                </button>
                            </form>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="{{ route('usuarios.settings') }}">Configuración</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Cerrar sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row">
                <nav class="col-md-2 sidebar">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contactos.*') ? 'active' : '' }}" href="{{ route('contactos.index') }}">
                                <i class="bi bi-person-lines-fill me-2"></i>Contactos
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}" href="{{ route('categorias.index') }}">
                                <i class="bi bi-tag me-2"></i>Categorías
                            </a>
                        </li>
                        @if (auth()->user()->role_id == 1)
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}" href="{{ route('usuarios.index') }}">
                                    <i class="bi bi-people-fill me-2"></i>Usuarios
                                </a>
                            </li>
                        @endif
                        <hr class="my-3">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('usuarios.settings') }}">
                                <i class="bi bi-gear me-2"></i>Configuración
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#aboutModal">
                                <i class="bi bi-info-circle me-2"></i>Acerca de
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link text-start p-0">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </nav>

                <main class="col-md-10 main-content">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Errores encontrados:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        <!-- Modal Acerca de -->
        <div class="modal fade" id="aboutModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Acerca de {{ config('app.name') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <h6 class="mb-3"><strong>Versión:</strong> 1.0.0</h6>
                        <p class="mb-3">Sistema profesional de gestión de contactos con funcionalidades avanzadas de organización y búsqueda.</p>
                        <p class="mb-3"><strong>Características:</strong></p>
                        <ul>
                            <li>Autenticación segura con bloqueo por intentos</li>
                            <li>Gestión de contactos personalizada</li>
                            <li>Categorización y filtrado avanzado</li>
                            <li>Tema oscuro/claro</li>
                            <li>Exportación a PDF/CSV</li>
                            <li>Auditoría de cambios</li>
                        </ul>
                        <p class="text-muted small">© {{ date('Y') }} - Desarrollado con Laravel</p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Alternador de tema
        const themeToggle = document.getElementById('themeToggle');
        const body = document.body;
        const storedTheme = localStorage.getItem('theme') || 'light';

        function setTheme(theme) {
            body.classList.remove('light-mode', 'dark-mode');
            body.classList.add(theme + '-mode');
            localStorage.setItem('theme', theme);
            
            if (themeToggle) {
                themeToggle.innerHTML = theme === 'dark' 
                    ? '<i class="bi bi-sun-fill"></i>' 
                    : '<i class="bi bi-moon-fill"></i>';
            }
        }

        setTheme(storedTheme);
        
        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                const currentTheme = body.classList.contains('light-mode') ? 'light' : 'dark';
                setTheme(currentTheme === 'light' ? 'dark' : 'light');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>

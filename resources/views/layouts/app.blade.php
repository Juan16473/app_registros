<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>App Registros de Cerdo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">🐖 Registros Cerdo</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Inicio -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            Inicio
                        </a>
                    </li>
                    <!-- Ver Animales -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('animales.index') ? 'active' : '' }}" href="{{ route('animales.index') }}">
                            Ver Animales
                        </a>
                    </li>
                    <!-- Registrar Animal -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('animales.create') ? 'active' : '' }}" href="{{ route('animales.create') }}">
                            Registrar Animal
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>

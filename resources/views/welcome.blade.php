
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registro de Canciones</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #17172e;
        }

        .hero {
            background: linear-gradient(135deg, #17172e, #493b83);
            color: white;
            padding: 90px 20px;
            border-radius: 0 0 30px 30px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,.07);
        }

        .icono {
            font-size: 38px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            🎵 Registro de Canciones
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('canciones.index') }}">
                        Canciones
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">
            Tu música, organizada en un solo lugar
        </h1>

        <p class="lead mt-3">
            Administra, consulta y organiza tu colección musical.
        </p>

        <a href="{{ route('canciones.index') }}"
           class="btn btn-light btn-lg mt-3">
            Entrar al registro de canciones
        </a>
    </div>
</section>

<main class="container py-5" id="funciones">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Panel principal</h2>
        <p class="text-secondary">
            Sistema de administración de canciones
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <div class="icono">🎼</div>
                <h4 class="mt-3">Canciones</h4>
                <p class="text-secondary">
                    Registra y organiza información de tus canciones.
                </p>
                <a href="{{ route('canciones.index') }}"
                   class="btn btn-outline-primary">
                    Ver canciones
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <div class="icono">🎤</div>
                <h4 class="mt-3">Artistas</h4>
                <p class="text-secondary">
                    Consulta los artistas relacionados con las canciones.
                </p>
                <a href="{{ route('artistas.index') }}" class="btn btn-outline-primary">Ver artistas</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center h-100">
                <div class="icono">💿</div>
                <h4 class="mt-3">Álbumes</h4>
                <p class="text-secondary">
                    Organiza las canciones por álbum.
                </p>
                <a href="{{ route('albums.index') }}" class="btn btn-outline-primary">Ver álbumes</a>
            </div>
        </div>

    </div>

    <div class="text-center mt-5">
        <p class="text-secondary">
            Proyecto académico | Laravel, PHP, MySQL y Bootstrap
        </p>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

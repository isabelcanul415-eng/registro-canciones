
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Canción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1>Editar Canción</h1>

    <form action="{{ route('canciones.update', $cancion->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="titulo" class="form-control"
                   value="{{ $cancion->titulo }}" required>
        </div>

        <div class="mb-3">
            <label>Artista</label>
            <input type="text" name="artista" class="form-control"
                   value="{{ $cancion->artista }}" required>
        </div>

        <div class="mb-3">
            <label>Género</label>
            <input type="text" name="genero" class="form-control"
                   value="{{ $cancion->genero }}" required>
        </div>

        <div class="mb-3">
            <label>Álbum</label>
            <input type="text" name="album" class="form-control"
                   value="{{ $cancion->album }}" required>
        </div>

        <button type="submit" class="btn btn-success">
            Actualizar canción
        </button>

        <a href="{{ route('canciones.index') }}" class="btn btn-secondary">
            Regresar
        </a>
    </form>

</body>
</html>

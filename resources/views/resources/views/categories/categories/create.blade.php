<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crear Categoría</title>
</head>
<body>
    <h1>Formulario Categorías</h1>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <label for="name">Nombre de la categoría:</label>
        <input type="text" name="name" required>
        <button type="submit">Guardar</button>
    </form>

    <br>
    <a href="{{ route('categories.index') }}">Ver categorías</a>
</body>
</html>

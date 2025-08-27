<!DOCTYPE html>
<html>
<head>
    <title>Adivina el Número</title>
</head>
<body>
    <h1>Juego: Adivina el Número (1 al 70)</h1>

    @if (isset($mensaje))
        <p><strong>{{ $mensaje }}</strong></p>
    @endif

    <form method="POST" action="{{ route('adivinar.verificar') }}">
        @csrf
        <label>Ingresa tu número:</label>
        <input type="number" name="numero" min="1" max="70" required>
        <button type="submit">Adivinar</button>
    </form>

    @if (session()->has('intentos'))
        <p>Intentos: {{ session('intentos') }}</p>
    @endif
</body>
</html>

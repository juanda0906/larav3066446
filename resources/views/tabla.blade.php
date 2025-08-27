<!DOCTYPE html>
<html>

<head>
    <title>Tabla de Multiplicar</title>
</head>

<body>
    <h1>Tabla de multiplicar (1 al 10)</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tabla.mostrar') }}">
        @csrf
        <label for="numero">Número (1-10):</label>
        <input type="number" name="numero" min="1" max="10" required>
        <button type="submit">Mostrar tabla</button>
    </form>

    @isset($tabla)
        <h2>Tabla del {{ $numero }}</h2>
        <ul>
            @foreach ($tabla as $linea)
                <li>{{ $linea }}</li>
            @endforeach
        </ul>
    @endisset
</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <title>Verificar Notas</title>
</head>

<body>
    <h1>Ingresar 5 notas (de 0 a 5)</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @isset($mensaje)
        <h3>{{ $mensaje }}</h3>
    @endisset

    <form method="POST" action="{{ route('notas.verificar') }}">
        @csrf
        @for ($i = 1; $i <= 5; $i++)
            <label>Nota {{ $i }}:</label>
            <input type="number" step="0.1" min="0" max="5" name="notas[]" required><br><br>
        @endfor
        <button type="submit">Enviar</button>
    </form>
</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <title>Calcular Factorial</title>
</head>

<body>
    <h1>Calcular el Factorial de un Número (1 al 10)</h1>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('factorial.calculate') }}">
        @csrf
        <label for="number">Número:</label>
        <input type="number" name="number" min="1" max="10" required>
        <button type="submit">Calcular</button>
    </form>

    @isset($factorial)
        <h2>El factorial de {{ $number }} es: {{ $factorial }}</h2>
        <p>({{ $operacion }})</p>
    @endisset
</body>

</html>

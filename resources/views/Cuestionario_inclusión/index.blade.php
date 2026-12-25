
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuestionarios de inclusión</title>
</head>
<body>

    <h1>Registrar cuestionario de inclusión</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('bienestar.cuestionarios.store') }}" method="POST">
        @csrf

        <label>ID del estudiante:</label>
        <input type="number" name="id_estudiante" required>
        <br><br>

        <label>ID del usuario que aplica:</label>
        <input type="number" name="id_usuario_aplica">
        <br><br>

        <label>Fecha de aplicación:</label>
        <input type="date" name="fecha_aplicacion" required>
        <br><br>

        <label>Instrumento:</label>
        <input type="text" name="instrumento" maxlength="150" required>
        <br><br>

        <label>Respuestas:</label>
        <textarea name="respuestas"></textarea>
        <br><br>

        <label>Resultado:</label>
        <textarea name="resultado"></textarea>
        <br><br>

        <label>Observaciones:</label>
        <textarea name="observaciones"></textarea>
        <br><br>

        <button type="submit">Registrar cuestionario</button>
    </form>

    <hr>

    <h2>Cuestionarios registrados</h2>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Estudiante</th>
                <th>Usuario que aplica</th>
                <th>Fecha</th>
                <th>Instrumento</th>
                <th>Respuestas</th>
                <th>Resultado</th>
                <th>Observaciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($cuestionarios as $cuestionario)
                <tr>
                    <td>{{ $cuestionario->id_cuestionario }}</td>
                    <td>{{ $cuestionario->id_estudiante }}</td>
                    <td>{{ $cuestionario->id_usuario_aplica }}</td>
                    <td>{{ $cuestionario->fecha_aplicacion }}</td>
                    <td>{{ $cuestionario->instrumento }}</td>
                    <td>{{ json_encode($cuestionario->respuestas, JSON_UNESCAPED_UNICODE) }}</td>
                    <td>{{ $cuestionario->resultado }}</td>
                    <td>{{ $cuestionario->observaciones }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No hay cuestionarios registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

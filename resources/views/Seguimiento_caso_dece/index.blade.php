
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de casos DECE</title>
</head>
<body>

    <h1>Registrar seguimiento de caso DECE</h1>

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

    <form action="{{ route('bienestar.seguimientos.store', $casoId ?? '') }}" method="POST">
        @csrf

        <label>ID del caso:</label>
        <input type="number" name="caso_id" value="{{ $casoId ?? '' }}" required>
        <br><br>

        <label>Fecha de seguimiento:</label>
        <input type="date" name="fecha_seguimiento" required>
        <br><br>

        <label>Acción realizada:</label>
        <textarea name="accion_realizada" required></textarea>
        <br><br>

        <label>Nuevo estado:</label>
        <input type="text" name="estado_nuevo" maxlength="30" required>
        <br><br>

        <label>Observaciones:</label>
        <textarea name="observaciones" maxlength="255"></textarea>
        <br><br>

        <button type="submit">Registrar seguimiento</button>
    </form>

    <hr>

    <h2>Seguimientos registrados</h2>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>ID del caso</th>
                <th>Fecha</th>
                <th>Acción realizada</th>
                <th>Nuevo estado</th>
                <th>Observaciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($seguimientos as $seguimiento)
                <tr>
                    <td>{{ $seguimiento->id }}</td>
                    <td>{{ $seguimiento->caso_id }}</td>
                    <td>{{ $seguimiento->fecha_seguimiento }}</td>
                    <td>{{ $seguimiento->accion_realizada }}</td>
                    <td>{{ $seguimiento->estado_nuevo }}</td>
                    <td>{{ $seguimiento->observaciones }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay seguimientos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

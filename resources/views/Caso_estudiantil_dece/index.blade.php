
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casos estudiantiles DECE</title>
</head>
<body>

    <h1>Registrar caso estudiantil DECE</h1>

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

    <form action="{{ route('bienestar.casos.store') }}" method="POST">
        @csrf

        <label>Código del caso:</label>
        <input type="text" name="codigo" maxlength="10" required>
        <br><br>

        <label>ID del estudiante:</label>
        <input type="number" name="estudiante_id" required>
        <br><br>

        <label>Tipo de caso:</label>
        <input type="text" name="tipo_caso" maxlength="50" required>
        <br><br>

        <label>Descripción:</label>
        <textarea name="descripcion" required></textarea>
        <br><br>

        <label>Fecha de registro:</label>
        <input type="date" name="fecha_registro" required>
        <br><br>

        <label>Estado:</label>
        <input type="text" name="estado" maxlength="30" required>
        <br><br>

        <button type="submit">Registrar caso</button>
    </form>

    <hr>

    <h2>Casos estudiantiles registrados</h2>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Estudiante</th>
                <th>Tipo de caso</th>
                <th>Descripción</th>
                <th>Fecha de registro</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($casos as $caso)
                <tr>
                    <td>{{ $caso->id }}</td>
                    <td>{{ $caso->codigo }}</td>
                    <td>{{ $caso->estudiante_id }}</td>
                    <td>{{ $caso->tipo_caso }}</td>
                    <td>{{ $caso->descripcion }}</td>
                    <td>{{ $caso->fecha_registro }}</td>
                    <td>{{ $caso->estado }}</td>
                    <td>
                        <a href="{{ route('bienestar.casos.show', $caso->id) }}">
                            Ver seguimiento
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No hay casos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

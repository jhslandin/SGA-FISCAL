@extends('sga.layouts.app')

@section('title', 'CU20 · Horarios de clases')
@section('description', 'Administre los bloques de clase de lunes a viernes.')

@section('content')
<section class="panel">
    <div class="sga-toolbar">
        <h3 class="section-title">Registros guardados</h3>
        <a class="btn btn-primary" href="{{ route('sga-prototipo.horarios.create') }}">Nuevo horario</a>
    </div>
    <div class="table-wrap" role="region" aria-label="Tabla de horarios de clases" tabindex="0">
        <table class="table sga-table">
            <thead><tr><th scope="col">Horario lectivo</th><th scope="col">Inicio</th><th scope="col">Fin</th><th scope="col">Lunes</th><th scope="col">Martes</th><th scope="col">Miércoles</th><th scope="col">Jueves</th><th scope="col">Viernes</th><th scope="col">Acciones</th></tr></thead>
            <tbody>
                @forelse($registros as $registro)
                    <tr>
                        <td>{{ $registro->horario_lectivo }}</td>
                        <td class="sga-time">{{ substr($registro->hora_inicio, 0, 5) }}</td>
                        <td class="sga-time">{{ substr($registro->hora_fin, 0, 5) }}</td>
                        <td>{{ $registro->lunes }}</td>
                        <td>{{ $registro->martes }}</td>
                        <td>{{ $registro->miercoles }}</td>
                        <td>{{ $registro->jueves }}</td>
                        <td>{{ $registro->viernes }}</td>
                        <td><div class="sga-actions">
                            <a class="btn btn-outline" href="{{ route('sga-prototipo.horarios.edit', $registro) }}">Editar</a>
                            <form method="POST" action="{{ route('sga-prototipo.horarios.destroy', $registro) }}" onsubmit="return confirm('¿Eliminar este registro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td class="sga-empty" colspan="9">No hay registros. Utilice el botón de registro para agregar uno.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="mini-note">Datos guardados en la base SQLite local de pruebas.</p>
</section>
@endsection

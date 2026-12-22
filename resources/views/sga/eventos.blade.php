@extends('sga.layouts.app')

@section('title', 'CU13 · Eventos institucionales')
@section('description', 'Organice los eventos institucionales.')

@section('content')
<section class="panel">
    <div class="sga-toolbar">
        <h3 class="section-title">Registros guardados</h3>
        <a class="btn btn-primary" href="{{ route('sga-prototipo.eventos.create') }}">Nuevo evento</a>
    </div>
    <div class="table-wrap" role="region" aria-label="Tabla de eventos institucionales" tabindex="0">
        <table class="table sga-table">
            <thead><tr><th scope="col">Código</th><th scope="col">Nombre</th><th scope="col">Descripción</th><th scope="col">Fecha inicio</th><th scope="col">Fecha fin</th><th scope="col">Lugar</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr></thead>
            <tbody>
                @forelse($registros as $registro)
                    <tr>
                        <td>{{ $registro->codigo }}</td>
                        <td>{{ $registro->nombre }}</td>
                        <td>{{ $registro->descripcion }}</td>
                        <td class="sga-date">{{ $registro->fecha_inicio }}</td>
                        <td class="sga-date">{{ $registro->fecha_fin }}</td>
                        <td>{{ $registro->lugar }}</td>
                        <td class="sga-state">{{ $registro->estado }}</td>
                        <td><div class="sga-actions">
                            <a class="btn btn-outline" href="{{ route('sga-prototipo.eventos.edit', $registro) }}">Editar</a>
                            <form method="POST" action="{{ route('sga-prototipo.eventos.destroy', $registro) }}" onsubmit="return confirm('¿Eliminar este evento? Las actividades asociadas quedarán sin evento.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td class="sga-empty" colspan="8">No hay registros. Utilice el botón de registro para agregar uno.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="mini-note">Datos guardados en la base SQLite local de pruebas.</p>
</section>
@endsection

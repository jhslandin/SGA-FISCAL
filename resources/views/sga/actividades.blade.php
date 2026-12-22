@extends('sga.layouts.app')

@section('title', 'CU14 · Actividades escolares')
@section('description', 'Asigne actividades, responsables y fechas límite.')

@section('content')
<section class="panel">
    <div class="sga-toolbar">
        <h3 class="section-title">Registros guardados</h3>
        <a class="btn btn-primary" href="{{ route('sga-prototipo.actividades.create') }}">Nueva actividad</a>
    </div>
    <div class="table-wrap" role="region" aria-label="Tabla de actividades escolares" tabindex="0">
        <table class="table sga-table">
            <thead><tr><th scope="col">Evento</th><th scope="col">Actividad</th><th scope="col">Descripción</th><th scope="col">Responsable</th><th scope="col">Fecha límite</th><th scope="col">Estado</th><th scope="col">Acciones</th></tr></thead>
            <tbody>
                @forelse($registros as $registro)
                    <tr>
                        <td>{{ $registro->evento?->nombre ?? 'Sin evento' }}</td>
                        <td>{{ $registro->nombre }}</td>
                        <td>{{ $registro->descripcion }}</td>
                        <td>{{ $registro->responsable }}</td>
                        <td class="sga-date">{{ $registro->fecha_limite }}</td>
                        <td class="sga-state">{{ $registro->estado }}</td>
                        <td><div class="sga-actions">
                            <a class="btn btn-outline" href="{{ route('sga-prototipo.actividades.edit', $registro) }}">Editar</a>
                            <form method="POST" action="{{ route('sga-prototipo.actividades.destroy', $registro) }}" onsubmit="return confirm('¿Eliminar este registro?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td class="sga-empty" colspan="7">No hay registros. Utilice el botón de registro para agregar uno.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="mini-note">Datos guardados en la base SQLite local de pruebas.</p>
</section>
@endsection

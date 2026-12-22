@extends('sga.layouts.app')

@section('title', 'Actividades escolares')
@section('description', 'Consulta de actividades y su estado.')

@section('content')
<section class="panel">
    <h3 class="section-title">Actividades registradas</h3>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th scope="col">Actividad</th><th scope="col">Responsable</th><th scope="col">Fecha</th><th scope="col">Estado</th></tr></thead>
            <tbody>
                <tr><td>Revisión de planificación</td><td>Coordinación académica</td><td>12/01/2027</td><td><span class="badge badge-warning">Pendiente</span></td></tr>
<tr><td>Jornada de lectura</td><td>Docentes</td><td>19/01/2027</td><td><span class="badge badge-warning">Planificada</span></td></tr>
            </tbody>
        </table>
    </div>
    <p class="mini-note">Datos de ejemplo para comprobar la plantilla visual. Las operaciones de registro, modificación y eliminación requieren la integración del CRUD.</p>
</section>
@endsection

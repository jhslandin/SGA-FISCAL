@extends('sga.layouts.app')

@section('title', 'CU20 · Horarios de clases')
@section('description', 'Consulta de la planificación semanal de clases.')

@section('content')
<section class="panel">
    <h3 class="section-title">Horarios registrados</h3>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th scope="col">Día</th><th scope="col">Curso</th><th scope="col">Asignatura</th><th scope="col">Hora</th></tr></thead>
            <tbody>
                <tr><td>Lunes</td><td>8.º EGB A</td><td>Matemática</td><td>07:00–08:00</td></tr>
<tr><td>Martes</td><td>9.º EGB A</td><td>Lengua y Literatura</td><td>08:00–09:00</td></tr>
<tr><td>Miércoles</td><td>10.º EGB A</td><td>Ciencias Naturales</td><td>09:00–10:00</td></tr>
            </tbody>
        </table>
    </div>
    <p class="mini-note">Datos de ejemplo para comprobar la plantilla visual. Las operaciones de registro, modificación y eliminación requieren la integración del CRUD.</p>
</section>
@endsection

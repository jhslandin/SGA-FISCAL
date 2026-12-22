@extends('sga.layouts.app')

@section('title', 'Eventos institucionales')
@section('description', 'Consulta de los eventos programados por la institución.')

@section('content')
<section class="panel">
    <h3 class="section-title">Eventos programados</h3>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th scope="col">Evento</th><th scope="col">Fecha</th><th scope="col">Lugar</th><th scope="col">Estado</th></tr></thead>
            <tbody>
                <tr><td>Reunión de representantes</td><td>15/01/2027</td><td>Auditorio</td><td><span class="badge badge-warning">Programado</span></td></tr>
<tr><td>Casa abierta</td><td>22/01/2027</td><td>Patio central</td><td><span class="badge badge-warning">Programado</span></td></tr>
            </tbody>
        </table>
    </div>
    <p class="mini-note">Datos de ejemplo para comprobar la plantilla visual. Las operaciones de registro, modificación y eliminación requieren la integración del CRUD.</p>
</section>
@endsection

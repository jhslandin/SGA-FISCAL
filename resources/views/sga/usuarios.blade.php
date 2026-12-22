@extends('sga.layouts.app')

@section('title', 'CU01 · Administrar usuarios')
@section('description', 'Consulta de cuentas y roles institucionales.')

@section('content')
<section class="panel">
    <h3 class="section-title">Usuarios registrados</h3>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th scope="col">Usuario</th><th scope="col">Nombre</th><th scope="col">Rol</th><th scope="col">Estado</th></tr></thead>
            <tbody>
                <tr><td>admin01</td><td>María López</td><td>Administrador</td><td><span class="badge badge-success">Activo</span></td></tr>
<tr><td>rector01</td><td>Carlos Torres</td><td>Rector</td><td><span class="badge badge-success">Activo</span></td></tr>
<tr><td>docente01</td><td>Ana Vera</td><td>Docente</td><td><span class="badge badge-warning">Inactivo</span></td></tr>
            </tbody>
        </table>
    </div>
    <p class="mini-note">Datos de ejemplo para comprobar la plantilla visual. Las operaciones de registro, modificación y eliminación requieren la integración del CRUD.</p>
</section>
@endsection

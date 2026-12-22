@extends('sga.layouts.app')

@section('title', 'Panel principal')
@section('description', 'Seleccione un módulo para continuar.')

@section('content')
<section class="panel">
    <h3 class="section-title">Módulos del sistema</h3>
    <div class="card-grid">
        <a class="card-link" href="{{ route('sga-prototipo.usuarios') }}"><h3>Administrar usuarios</h3><p>Consulte las cuentas y los roles institucionales.</p></a>
        <a class="card-link" href="{{ route('sga-prototipo.horarios') }}"><h3>Horarios de clases</h3><p>Registre y administre la planificación semanal.</p></a>
        <a class="card-link" href="{{ route('sga-prototipo.eventos') }}"><h3>Eventos institucionales</h3><p>Registre y administre los eventos institucionales.</p></a>
        <a class="card-link" href="{{ route('sga-prototipo.actividades') }}"><h3>Actividades escolares</h3><p>Organice actividades y responsables.</p></a>
    </div>
</section>
<section class="panel muted">
    <h3 class="section-title">Entorno de trabajo</h3>
    <p class="section-description">Los módulos de horarios, eventos y actividades utilizan registros persistentes en la base de datos local.</p>
    <p class="mini-note">El módulo de usuarios sigue siendo una vista de ejemplo. Los CRUD son para pruebas locales; falta integrar los permisos y la base de datos del grupo.</p>
</section>
@endsection

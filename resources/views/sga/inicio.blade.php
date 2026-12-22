@extends('sga.layouts.app')

@section('title', 'Panel principal')
@section('description', 'Seleccione un módulo para continuar.')

@section('content')
<section class="panel">
    <h3 class="section-title">Módulos del sistema</h3>
    <div class="card-grid">
        <a class="card-link" href="{{ route('sga-prototipo.usuarios') }}"><h3>Administrar usuarios</h3><p>Consulte las cuentas y los roles institucionales.</p></a>
        <a class="card-link" href="{{ route('sga-prototipo.horarios') }}"><h3>Horarios de clases</h3><p>Consulte la organización de las jornadas académicas.</p></a>
        <a class="card-link" href="{{ route('sga-prototipo.eventos') }}"><h3>Eventos institucionales</h3><p>Revise los eventos programados.</p></a>
        <a class="card-link" href="{{ route('sga-prototipo.actividades') }}"><h3>Actividades escolares</h3><p>Consulte las actividades planificadas.</p></a>
    </div>
</section>
<section class="panel muted">
    <h3 class="section-title">Información de la interfaz</h3>
    <p class="section-description">Esta plantilla mantiene el encabezado, el menú lateral y los estilos en todas las páginas del sistema.</p>
    <p class="mini-note">Prototipo de navegación. Los módulos muestran información de ejemplo, sin conexión a la base de datos.</p>
</section>
@endsection

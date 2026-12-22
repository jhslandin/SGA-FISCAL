@extends('sga.layouts.app')

@section('title', $registro->exists ? 'Editar evento' : 'Registrar evento')
@section('description', 'Complete los datos del formulario.')

@section('content')
<section class="panel">
    <h3 class="section-title">Datos del evento</h3>
    <form class="sga-form" method="POST" action="{{ $registro->exists ? route('sga-prototipo.eventos.update', $registro) : route('sga-prototipo.eventos.store') }}">
        @csrf
        @if($registro->exists)
            @method('PUT')
        @endif
        <div class="row"><div class="col"><div class="form-group">
        <label for="codigo">Código</label>
        <input class="form-control" id="codigo" name="codigo" type="text" value="{{ old('codigo', $registro->codigo) }}" required maxlength="10" placeholder="Ej.: EV001" @error('codigo') aria-invalid="true" aria-describedby="error-codigo" @enderror>
        @error('codigo') <small class="invalid-feedback" id="error-codigo">{{ $message }}</small> @enderror
    </div></div><div class="col"><div class="form-group">
        <label for="nombre">Nombre del evento</label>
        <input class="form-control" id="nombre" name="nombre" type="text" value="{{ old('nombre', $registro->nombre) }}" required maxlength="100" @error('nombre') aria-invalid="true" aria-describedby="error-nombre" @enderror>
        @error('nombre') <small class="invalid-feedback" id="error-nombre">{{ $message }}</small> @enderror
    </div></div></div>
<div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea class="form-control" id="descripcion" name="descripcion" required maxlength="255" @error('descripcion') aria-invalid="true" aria-describedby="error-descripcion" @enderror>{{ old('descripcion', $registro->descripcion) }}</textarea>
        @error('descripcion') <small class="invalid-feedback" id="error-descripcion">{{ $message }}</small> @enderror
    </div>
<div class="row"><div class="col"><div class="form-group">
        <label for="fecha_inicio">Fecha de inicio</label>
        <input class="form-control" id="fecha_inicio" name="fecha_inicio" type="date" value="{{ old('fecha_inicio', $registro->fecha_inicio) }}" required @error('fecha_inicio') aria-invalid="true" aria-describedby="error-fecha_inicio" @enderror>
        @error('fecha_inicio') <small class="invalid-feedback" id="error-fecha_inicio">{{ $message }}</small> @enderror
    </div></div><div class="col"><div class="form-group">
        <label for="fecha_fin">Fecha de fin</label>
        <input class="form-control" id="fecha_fin" name="fecha_fin" type="date" value="{{ old('fecha_fin', $registro->fecha_fin) }}" required @error('fecha_fin') aria-invalid="true" aria-describedby="error-fecha_fin" @enderror>
        @error('fecha_fin') <small class="invalid-feedback" id="error-fecha_fin">{{ $message }}</small> @enderror
    </div></div></div>
<div class="row"><div class="col"><div class="form-group">
        <label for="lugar">Lugar</label>
        <input class="form-control" id="lugar" name="lugar" type="text" value="{{ old('lugar', $registro->lugar) }}" required maxlength="100" @error('lugar') aria-invalid="true" aria-describedby="error-lugar" @enderror>
        @error('lugar') <small class="invalid-feedback" id="error-lugar">{{ $message }}</small> @enderror
    </div></div><div class="col"><div class="form-group">
        <label for="estado">Estado</label>
        <input class="form-control" id="estado" name="estado" type="text" list="estados" value="{{ old('estado', $registro->estado) }}" required maxlength="30" @error('estado') aria-invalid="true" aria-describedby="error-estado" @enderror>
        <datalist id="estados"><option value="Programado"><option value="Pendiente"><option value="En curso"><option value="Finalizado"><option value="Cancelado"></datalist>
        @error('estado') <small class="invalid-feedback" id="error-estado">{{ $message }}</small> @enderror
    </div></div></div>
        <div class="btn-group">
            <a class="btn btn-secondary" href="{{ route('sga-prototipo.eventos') }}">Cancelar</a>
            <button class="btn btn-primary" type="submit">{{ $registro->exists ? 'Guardar cambios' : 'Registrar' }}</button>
        </div>
    </form>
</section>
@endsection

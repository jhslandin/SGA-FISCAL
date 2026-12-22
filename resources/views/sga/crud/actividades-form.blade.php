@extends('sga.layouts.app')

@section('title', $registro->exists ? 'Editar actividad' : 'Registrar actividad')
@section('description', 'Complete los datos del formulario.')

@section('content')
<section class="panel">
    <h3 class="section-title">Datos de la actividad</h3>
    <form class="sga-form" method="POST" action="{{ $registro->exists ? route('sga-prototipo.actividades.update', $registro) : route('sga-prototipo.actividades.store') }}">
        @csrf
        @if($registro->exists)
            @method('PUT')
        @endif
        <div class="form-group">
        <label for="evento_id">Evento asociado (opcional)</label>
        <select class="form-control" id="evento_id" name="evento_id" @error('evento_id') aria-invalid="true" aria-describedby="error-evento_id" @enderror>
            <option value="">Sin evento asociado</option>
            @foreach($eventos as $evento)
                <option value="{{ $evento->id }}" @selected((string) old('evento_id', $registro->evento_id) === (string) $evento->id)>{{ $evento->codigo }} · {{ $evento->nombre }}</option>
            @endforeach
        </select>
        @error('evento_id') <small class="invalid-feedback" id="error-evento_id">{{ $message }}</small> @enderror
    </div>
<div class="form-group">
        <label for="nombre">Nombre de la actividad</label>
        <input class="form-control" id="nombre" name="nombre" type="text" value="{{ old('nombre', $registro->nombre) }}" required maxlength="100" @error('nombre') aria-invalid="true" aria-describedby="error-nombre" @enderror>
        @error('nombre') <small class="invalid-feedback" id="error-nombre">{{ $message }}</small> @enderror
    </div>
<div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea class="form-control" id="descripcion" name="descripcion" required maxlength="255" @error('descripcion') aria-invalid="true" aria-describedby="error-descripcion" @enderror>{{ old('descripcion', $registro->descripcion) }}</textarea>
        @error('descripcion') <small class="invalid-feedback" id="error-descripcion">{{ $message }}</small> @enderror
    </div>
<div class="form-group">
        <label for="responsable">Responsable</label>
        <input class="form-control" id="responsable" name="responsable" type="text" value="{{ old('responsable', $registro->responsable) }}" required maxlength="100" @error('responsable') aria-invalid="true" aria-describedby="error-responsable" @enderror>
        @error('responsable') <small class="invalid-feedback" id="error-responsable">{{ $message }}</small> @enderror
    </div>
<div class="row"><div class="col"><div class="form-group">
        <label for="fecha_limite">Fecha límite</label>
        <input class="form-control" id="fecha_limite" name="fecha_limite" type="date" value="{{ old('fecha_limite', $registro->fecha_limite) }}" required @error('fecha_limite') aria-invalid="true" aria-describedby="error-fecha_limite" @enderror>
        @error('fecha_limite') <small class="invalid-feedback" id="error-fecha_limite">{{ $message }}</small> @enderror
    </div></div><div class="col"><div class="form-group">
        <label for="estado">Estado</label>
        <input class="form-control" id="estado" name="estado" type="text" list="estados" value="{{ old('estado', $registro->estado) }}" required maxlength="30" @error('estado') aria-invalid="true" aria-describedby="error-estado" @enderror>
        <datalist id="estados"><option value="Programado"><option value="Pendiente"><option value="En curso"><option value="Finalizado"><option value="Cancelado"></datalist>
        @error('estado') <small class="invalid-feedback" id="error-estado">{{ $message }}</small> @enderror
    </div></div></div>
        <div class="btn-group">
            <a class="btn btn-secondary" href="{{ route('sga-prototipo.actividades') }}">Cancelar</a>
            <button class="btn btn-primary" type="submit">{{ $registro->exists ? 'Guardar cambios' : 'Registrar' }}</button>
        </div>
    </form>
</section>
@endsection

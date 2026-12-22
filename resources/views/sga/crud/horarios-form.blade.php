@extends('sga.layouts.app')

@section('title', $registro->exists ? 'Editar horario' : 'Registrar horario')
@section('description', 'Complete los datos del formulario.')

@section('content')
<section class="panel">
    <h3 class="section-title">Datos del horario</h3>
    <form class="sga-form" method="POST" action="{{ $registro->exists ? route('sga-prototipo.horarios.update', $registro) : route('sga-prototipo.horarios.store') }}">
        @csrf
        @if($registro->exists)
            @method('PUT')
        @endif
        <div class="form-group">
        <label for="horario_lectivo">Horario lectivo</label>
        <input class="form-control" id="horario_lectivo" name="horario_lectivo" type="text" value="{{ old('horario_lectivo', $registro->horario_lectivo) }}" required maxlength="100" placeholder="Ej.: 8.º EGB A · Jornada matutina" @error('horario_lectivo') aria-invalid="true" aria-describedby="error-horario_lectivo" @enderror>
        @error('horario_lectivo') <small class="invalid-feedback" id="error-horario_lectivo">{{ $message }}</small> @enderror
    </div>
<div class="row"><div class="col"><div class="form-group">
        <label for="hora_inicio">Hora de inicio</label>
        <input class="form-control" id="hora_inicio" name="hora_inicio" type="time" value="{{ old('hora_inicio', substr((string) $registro->hora_inicio, 0, 5)) }}" required step="60" @error('hora_inicio') aria-invalid="true" aria-describedby="error-hora_inicio" @enderror>
        @error('hora_inicio') <small class="invalid-feedback" id="error-hora_inicio">{{ $message }}</small> @enderror
    </div></div><div class="col"><div class="form-group">
        <label for="hora_fin">Hora de fin</label>
        <input class="form-control" id="hora_fin" name="hora_fin" type="time" value="{{ old('hora_fin', substr((string) $registro->hora_fin, 0, 5)) }}" required step="60" @error('hora_fin') aria-invalid="true" aria-describedby="error-hora_fin" @enderror>
        @error('hora_fin') <small class="invalid-feedback" id="error-hora_fin">{{ $message }}</small> @enderror
    </div></div></div>
<div class="row"><div class="col"><div class="form-group">
        <label for="lunes">Lunes</label>
        <input class="form-control" id="lunes" name="lunes" type="text" value="{{ old('lunes', $registro->lunes) }}" required maxlength="100" @error('lunes') aria-invalid="true" aria-describedby="error-lunes" @enderror>
        @error('lunes') <small class="invalid-feedback" id="error-lunes">{{ $message }}</small> @enderror
    </div></div><div class="col"><div class="form-group">
        <label for="martes">Martes</label>
        <input class="form-control" id="martes" name="martes" type="text" value="{{ old('martes', $registro->martes) }}" required maxlength="100" @error('martes') aria-invalid="true" aria-describedby="error-martes" @enderror>
        @error('martes') <small class="invalid-feedback" id="error-martes">{{ $message }}</small> @enderror
    </div></div></div>
<div class="row"><div class="col"><div class="form-group">
        <label for="miercoles">Miércoles</label>
        <input class="form-control" id="miercoles" name="miercoles" type="text" value="{{ old('miercoles', $registro->miercoles) }}" required maxlength="100" @error('miercoles') aria-invalid="true" aria-describedby="error-miercoles" @enderror>
        @error('miercoles') <small class="invalid-feedback" id="error-miercoles">{{ $message }}</small> @enderror
    </div></div><div class="col"><div class="form-group">
        <label for="jueves">Jueves</label>
        <input class="form-control" id="jueves" name="jueves" type="text" value="{{ old('jueves', $registro->jueves) }}" required maxlength="100" @error('jueves') aria-invalid="true" aria-describedby="error-jueves" @enderror>
        @error('jueves') <small class="invalid-feedback" id="error-jueves">{{ $message }}</small> @enderror
    </div></div></div>
<div class="form-group">
        <label for="viernes">Viernes</label>
        <input class="form-control" id="viernes" name="viernes" type="text" value="{{ old('viernes', $registro->viernes) }}" required maxlength="100" @error('viernes') aria-invalid="true" aria-describedby="error-viernes" @enderror>
        @error('viernes') <small class="invalid-feedback" id="error-viernes">{{ $message }}</small> @enderror
    </div>
        <div class="btn-group">
            <a class="btn btn-secondary" href="{{ route('sga-prototipo.horarios') }}">Cancelar</a>
            <button class="btn btn-primary" type="submit">{{ $registro->exists ? 'Guardar cambios' : 'Registrar' }}</button>
        </div>
    </form>
</section>
@endsection

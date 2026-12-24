@extends('biblioteca.layout')
@section('content')
<h2>Administración de biblioteca</h2><p class="intro">Seleccione el módulo que desea administrar.</p><div class="modules">@foreach(['catalogo'=>'Catálogo bibliográfico','bibliograficos'=>'Recursos bibliográficos','digitales'=>'Recursos digitales'] as $key=>$name)<section><h3>{{ $name }}</h3><p>Registrar, consultar, editar y eliminar recursos.</p><a class="btn btn-primary" href="{{ route('biblioteca.'.$key.'.index') }}">Administrar</a></section>@endforeach</div>
@endsection
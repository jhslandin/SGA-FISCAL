{{-- Universidad Nacional de Loja | Programación Web --}}
{{-- SGA Fiscal | Actividad 1.3 | Paul Alexander Castillo Villacis --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inicio') | SGA Fiscales</title>
    <link rel="stylesheet" href="{{ asset('css/sga-fiscal/estilos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sga-fiscal/plantilla.css') }}">
    @stack('styles')
</head>
<body>
    <div class="container sga-shell">
        <header class="sga-banner">
            <div class="topline">
                <div>
                    <div class="system-name">SISTEMA DE GESTIÓN ACADÉMICA · INSTITUCIÓN EDUCATIVA FISCAL</div>
                    <h1 class="sga-brand">SGA Fiscal</h1>
                </div>
                <span class="badge badge-success">Administrador · Demo</span>
            </div>
        </header>
        <div class="sga-layout">
            @include('sga.partials.sidebar')
            <main class="sga-main" id="contenido">
                <header class="header">
                    <h2>@yield('title')</h2>
                    <p>@yield('description')</p>
                </header>
                @yield('content')
            </main>
        </div>
        <footer class="footer">
            Proyecto académico · SGA para institución educativa fiscal
            <br><strong>Laravel Blade · Plantilla maestra y estilos</strong>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>

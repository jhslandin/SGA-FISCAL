<aside class="sga-sidebar">
    <nav aria-label="Menú lateral">
        <h3>Menú principal</h3>
        <p class="nav-group">Principal</p>
        <ul>
            <li><a href="{{ route('sga-prototipo.inicio') }}" class="{{ request()->routeIs('sga-prototipo.inicio') ? 'is-active' : '' }}" @if(request()->routeIs('sga-prototipo.inicio')) aria-current="page" @endif>Inicio</a></li>
        </ul>
        <p class="nav-group">Administración</p>
        <ul>
            <li><a href="{{ route('sga-prototipo.usuarios') }}" class="{{ request()->routeIs('sga-prototipo.usuarios') ? 'is-active' : '' }}" @if(request()->routeIs('sga-prototipo.usuarios')) aria-current="page" @endif>Usuarios</a></li>
        </ul>
        <p class="nav-group">Gestión académica</p>
        <ul>
            <li><a href="{{ route('sga-prototipo.horarios') }}" class="{{ request()->routeIs('sga-prototipo.horarios', 'sga-prototipo.horarios.*') ? 'is-active' : '' }}" @if(request()->routeIs('sga-prototipo.horarios', 'sga-prototipo.horarios.*')) aria-current="page" @endif>Horarios de clases</a></li>
            <li><a href="{{ route('sga-prototipo.eventos') }}" class="{{ request()->routeIs('sga-prototipo.eventos', 'sga-prototipo.eventos.*') ? 'is-active' : '' }}" @if(request()->routeIs('sga-prototipo.eventos', 'sga-prototipo.eventos.*')) aria-current="page" @endif>Eventos</a></li>
            <li><a href="{{ route('sga-prototipo.actividades') }}" class="{{ request()->routeIs('sga-prototipo.actividades', 'sga-prototipo.actividades.*') ? 'is-active' : '' }}" @if(request()->routeIs('sga-prototipo.actividades', 'sga-prototipo.actividades.*')) aria-current="page" @endif>Actividades</a></li>
        </ul>
    </nav>
</aside>

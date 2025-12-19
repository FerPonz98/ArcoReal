<aside id="sidebar" class="sidebar">
  <nav class="nav">
    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-active' : '' }}">Dashboard</a>
    <a href="#" class="nav-link">Documentos</a>
    <a href="{{ route('usuarios.index') }}" class="nav-link {{ request()->routeIs('usuarios.*') ? 'nav-active' : '' }}">Usuarios</a>
    <a href="#" class="nav-link">Reportes</a>
    <a href="#" class="nav-link">Perfil</a>
  </nav>
</aside>
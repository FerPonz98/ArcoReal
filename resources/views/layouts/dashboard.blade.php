<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>@yield('title','Panel')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/arcoreal-dashboard.css') }}">
  @stack('styles')
</head>
<body>
  @php
    $u = auth()->user();
    // usa nullsafe en todas las propiedades obtenidas del usuario
    $empresaLogo = $u?->empresa_logo ? asset('storage/'.$u->empresa_logo) : asset('img/logo.png');
    $empresaNombre = $u?->empresa ?? '';
    $userNombre = $u?->nombre ?? 'Usuario';
  @endphp

  <nav class="navbar">
    <div class="left">
      <!-- Botón solo visible en móvil -->
      <button id="sidebarToggle" class="btn-icon" aria-label="Menú" title="Menú">☰</button>
      <div class="brand">
        <img src="{{ $empresaLogo }}" alt="Logo" class="brand-logo">
      </div>
    </div>
    <div class="user-mini">
      <div class="user-info">
        <div class="user-name">{{ $userNombre }}</div>
        <div class="user-company">{{ $empresaNombre }}</div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn-primary" type="submit">Salir</button>
      </form>
    </div>
  </nav>

  <div class="layout">
    @include('partials.sidebar')

    <main class="main">
      <div class="container">
        @yield('hero')
        @yield('content')
        <div class="footer-space"></div>
      </div>
    </main>
  </div>

  <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="{{ asset('js/charts.js') }}"></script>
  <script src="{{ asset('js/sidebar.js') }}"></script>
  @stack('scripts')
</body>
</html>
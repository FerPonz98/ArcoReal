<header class="header" role="banner">
  <button class="header__menu-toggle" data-toggle="sidebar" aria-label="Abrir menú">
    ☰
  </button>
  <div style="display:flex;align-items:center;gap:.75rem;">
    <h1 style="font-size:1.05rem;font-weight:600;margin:0;">@yield('page-title','Dashboard')</h1>
  </div>
  <div class="header__actions">
    <div style="display:flex;align-items:center;gap:.65rem;">
      <div style="font-size:.75rem;text-align:right;">
        <strong>{{ auth()->user()->nombre ?? 'Admin' }}</strong><br>
        <span style="color:#6B7280;font-size:.65rem;">CI: {{ auth()->user()->ci ?? '---' }}</span>
      </div>
      <img class="avatar" src="{{ asset('img/avatar-default.png') }}" alt="Avatar">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button style="background:#13283A;color:#fff;border:none;padding:.55rem .85rem;border-radius:8px;font-size:.7rem;cursor:pointer;">
          Salir
        </button>
      </form>
    </div>
  </div>
</header>
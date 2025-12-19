<aside class="sidebar" role="navigation" aria-label="Menú lateral">
  <div class="sidebar__logo">
    <img src="{{ asset('img/logo-icam.png') }}" alt="Logo ICAM" style="height:60px;width:auto;border-radius:8px;object-fit:cover;">
    <span>ICAM Panel</span>
  </div>
  <nav class="sidebar__nav">
    <div class="nav-item active">
      @svg('heroicon-o-home') <span>Inicio</span>
    </div>
    <div class="nav-item">
      @svg('heroicon-o-document-text') <span>Documentos</span>
    </div>
    <div class="nav-item">
      @svg('heroicon-o-user-group') <span>Usuarios</span>
    </div>
    <div class="nav-item">
      @svg('heroicon-o-chart-bar') <span>Reportes</span>
    </div>
    <div class="nav-item">
      @svg('heroicon-o-bell') <span>Notificaciones</span>
    </div>
    <div class="nav-item">
      @svg('heroicon-o-cog') <span>Configuración</span>
    </div>
  </nav>
  <div class="sidebar__footer">&copy; {{ date('Y') }} ICAM</div>
</aside>
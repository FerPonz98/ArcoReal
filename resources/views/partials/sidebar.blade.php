@php
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;

$user = auth()->user();

$hasAuditTable = Schema::hasTable('audit_logs');
$pendingAudits = 0;
if ($hasAuditTable) {
    try {
        $pendingAudits = \App\Models\AuditLog::where('handled', false)->count();
    } catch (\Throwable $e) {
        $pendingAudits = 0;
    }
}

// Indicador temporal para nuevo feedback (cache con TTL corto)
$hasNewFeedbackIndicator = Cache::has('feedback:new-indicator');
@endphp

<aside class="sidebar" role="navigation" aria-label="Menú principal">
  <div class="sidebar-inner">
    <nav class="menu" role="menu" aria-label="Navegación principal">

      <a href="{{ Route::has('dashboard') ? route('dashboard') : '#' }}"
         class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"
         role="menuitem">
        <span class="menu-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="8" height="8" rx="2" fill="currentColor"/><rect x="13" y="3" width="8" height="5" rx="2" fill="currentColor" opacity="0.9"/><rect x="13" y="10" width="8" height="11" rx="2" fill="currentColor" opacity="0.7"/><rect x="3" y="13" width="8" height="7" rx="2" fill="currentColor" opacity="0.85"/></svg>
        </span>
        <span class="menu-label">Dashboard</span>
      </a>

      <a href="{{ Route::has('consulta.index') ? route('consulta.index') : '#' }}"
         class="menu-item {{ request()->routeIs('consulta.*') ? 'active' : '' }}"
         role="menuitem">
        <span class="menu-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 15a2 2 0 0 1-2 2H8l-5 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" fill="currentColor"/></svg>
        </span>
        <span class="menu-label">Asistente</span>
      </a>

      <a href="{{ Route::has('documentos.index') ? route('documentos.index') : '#' }}"
         class="menu-item {{ request()->routeIs('documentos.*') ? 'active' : '' }}"
         role="menuitem">
        <span class="menu-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 2h7l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z" fill="currentColor"/></svg>
        </span>
        <span class="menu-label">Documentos</span>
      </a>

      @if(!($user && method_exists($user, 'isAdmin') && $user->isAdmin()))
      <a href="{{ Route::has('feedback.create') ? route('feedback.create') : '#' }}"
         class="menu-item {{ request()->routeIs('feedback.create') ? 'active' : '' }}"
         role="menuitem">
        <span class="menu-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" fill="currentColor"/>
          </svg>
        </span>
        <span class="menu-label">Calificar</span>
      </a>
      @endif

      @if($user && method_exists($user, 'isAdmin') && $user->isAdmin())
        <a href="{{ Route::has('usuarios.index') ? route('usuarios.index') : '#' }}"
           class="menu-item {{ request()->routeIs('usuarios.*') ? 'active' : '' }}"
           role="menuitem">
          <span class="menu-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 11c1.66 0 3-1.34 3-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zM8 11c1.66 0 3-1.34 3-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3z" fill="currentColor"/><path d="M2 20c0-2.21 3.58-4 8-4s8 1.79 8 4v1H2v-1z" fill="currentColor" opacity="0.9"/></svg>
          </span>
          <span class="menu-label">Usuarios</span>
        </a>

        {{-- Reportes menu hidden per request
        <a href="{{ Route::has('reportes.index') ? route('reportes.index') : '#' }}"
           class="menu-item {{ request()->routeIs('reportes.*') ? 'active' : '' }}"
           role="menuitem">
          <span class="menu-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 13h2v7H3zM7 9h2v11H7zM11 5h2v15h-2zM15 3h2v17h-2zM19 1h2v19h-2z" fill="currentColor"/></svg>
          </span>
          <span class="menu-label">Reportes</span>
        </a>
        --}}

        <a href="{{ Route::has('auditoria.index') ? route('auditoria.index') : '#' }}"
           class="menu-item {{ request()->routeIs('auditoria.*') ? 'active' : '' }}"
           role="menuitem" aria-haspopup="false">
          <span class="menu-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 1L3 5v6c0 5 3.8 9.8 9 11 5.2-1.2 9-6 9-11V5l-9-4z" fill="currentColor"/></svg>
          </span>
          <span class="menu-label">Auditoría</span>
          @if($pendingAudits > 0)
            <span class="badge" aria-hidden="true">{{ $pendingAudits }}</span>
          @endif
        </a>

        <!-- Feedback (admin) con punto rojo temporal -->
        <a href="{{ Route::has('feedback.dashboard') ? route('feedback.dashboard') : '#' }}"
           class="menu-item {{ request()->routeIs('feedback.*') && !request()->routeIs('feedback.create') ? 'active' : '' }}"
           role="menuitem">
          <span class="menu-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2 12a10 10 0 1 0 18 6v-5a3 3 0 0 0-3-3H8A4 4 0 0 1 4 6V4A2 2 0 0 0 2 6v6z" fill="currentColor"/></svg>
          </span>
          <span class="menu-label">Feedback</span>
          @if($hasNewFeedbackIndicator)
            <span class="dot feedback-dot" aria-hidden="true" title="Nuevo feedback"></span>
          @endif
        </a>

        <a href="{{ Route::has('settings.index') ? route('settings.index') : '#' }}"
           class="menu-item {{ request()->routeIs('settings.*') ? 'active' : '' }}"
           role="menuitem">
          <span class="menu-icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.14 12.94a7.5 7.5 0 0 0 0-1.88l2.03-1.58a0.5 0.5 0 0 0 .12-0.65l-1.92-3.32a0.5 0.5 0 0 0-0.6-0.22l-2.39.96a7.4 7.4 0 0 0-1.6-0.93L14.5 2.1a0.5 0.5 0 0 0-0.5-0.1L10.9 3.1a7.4 7.4 0  0 0-1.6 0.93L6.9 3.08a0.5 0.5 0 0 0-0.6.22L4.4 6.62a0.5 0.5 0 0 0 .12.65L6.5 8.85a7.5 7.5 0 0 0 0 1.88L4.4 12.31a0.5 0.5 0 0 0-.12.65l1.92 3.32a0.5 0.5 0 0 0 .6.22l2.39-.96c.5.36 1.04.66 1.6.93l2.05 1.14c.17.09.36.09.5.01l3.1-1.02c.22-.08.34-.33.27-.56l-.57-2.49c.55-.46 1.03-1 1.42-1.62l2.39.96a0.5 0.5 0 0 0 .6-.22l1.92-3.32a0.5 0.5 0 0 0-.12-.65l-2.03-1.58z" fill="currentColor"/></svg>
          </span>
          <span class="menu-label">Configuración</span>
        </a>
      @endif

      <a href="{{ Route::has('help') ? route('help') : '#' }}"
         class="menu-item {{ request()->routeIs('help') ? 'active' : '' }}"
         role="menuitem">
        <span class="menu-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-2h2v2zm1.07-7.75l-.9.92C12.45 11.9 12 12.5 12 14h-2v-.5c0-1 .45-1.9 1.17-2.6l1.24-1.26A2 2 0 0 0 11 6.5C11 5.7 11.7 5 12.5 5S14 5.7 14 6.5c0 .5-.2.9-.53 1.25z" fill="currentColor"/></svg>
        </span>
        <span class="menu-label">Ayuda / FAQ</span>
      </a>

      <a href="{{ Route::has('usuarios.profile') ? route('usuarios.profile') : '#' }}"
         class="menu-item {{ request()->routeIs('usuarios.profile') ? 'active' : '' }}"
         role="menuitem">
        <span class="menu-icon" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="8" r="3" fill="currentColor"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6v1H4v-1z" fill="currentColor" opacity="0.9"/></svg>
        </span>
        <span class="menu-label">Perfil</span>
      </a>

    </nav>
  </div>
</aside>

<style>
/* Mantiene la estética burgundy y badges, añade el punto rojo */
.sidebar {
  width: 220px;
  background: linear-gradient(180deg, #6f0f0f 0%, #3f0707 100%);
  color: #fff;
  border-radius: 12px;
  padding: 14px;
  box-shadow: 0 12px 30px rgba(6,6,6,0.25);
}
.sidebar-inner { display:flex; flex-direction:column; gap:8px; }
.menu { display:flex; flex-direction:column; gap:6px; }
.menu-item {
  display:flex;
  align-items:center;
  gap:10px;
  padding:10px 12px;
  border-radius:10px;
  color: rgba(255,255,255,0.92);
  text-decoration:none;
  font-weight:600;
  transition:background .12s, transform .06s;
}
.menu-item .menu-icon { display:inline-flex; align-items:center; justify-content:center; color: rgba(255,255,255,0.95); }
.menu-item .menu-label { flex:1; }
.menu-item:hover { background: rgba(255,255,255,0.04); transform: translateY(-1px); }
.menu-item.active {
  background: rgba(255,255,255,0.08);
  box-shadow: inset 0 0 0 1px rgba(255,255,255,0.03);
}
.badge {
  background: #ff4d4f;
  color: #fff;
  font-weight:700;
  padding:4px 8px;
  border-radius:999px;
  font-size:0.8rem;
  margin-left:6px;
  box-shadow:0 6px 18px rgba(0,0,0,0.28);
}
/* Punto rojo temporal */
.dot {
  width: 10px;
  height: 10px;
  border-radius: 999px;
  background: #ff4d4f;
  display: inline-block;
  margin-left: 8px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.28);
}
@media (max-width:900px){
  .sidebar{ width:100%; border-radius:10px; padding:10px; }
  .menu { flex-direction:row; gap:6px; overflow:auto; }
  .menu-item { padding:8px 10px; white-space:nowrap; }
  .menu-item .menu-label { display:none; }
}
</style>

<script>
setTimeout(function () {
  document.querySelectorAll('.feedback-dot').forEach(function(el){ el.remove(); });
}, 12000); 
</script>
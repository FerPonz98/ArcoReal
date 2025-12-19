@extends('layouts.dashboard')

@section('title','Usuarios')
@section('subtitle','Gestiona usuarios del sistema')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/arcoreal-dashboard.css') }}">
<style>
  :root{
    --primary: #0f2430;
    --accent: #0b7a84;
    --muted: #6b7280;
    --danger: #dc2626;
    --bg: #f6f8f9;
    --card: #ffffff;
    --radius: 12px;
    --shadow: 0 12px 30px rgba(15,36,48,0.06);
    --control-height: 44px;
    --filters-width: 380px;
  }

  .users-wrap {
    max-width:1200px;
    margin:28px auto;
    padding: 12px;
  }

  .hero-card {
    background: var(--bg);
    padding:18px;
    border-radius:var(--radius);
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
    margin-bottom:18px;
    border:1px solid rgba(15,36,48,0.04);
  }
  .hero-left { display:flex; flex-direction:column; gap:6px }
  .hero-chip { font-size:0.85rem;color:var(--muted) }
  .hero-title { font-size:1.6rem;font-weight:800;color:var(--primary);margin:0 }
  .hero-sub { color:var(--muted); margin:0 }

  /* Controls / filtros - improved desktop layout */
  .controls-row {
    display:grid;
    grid-template-columns: 1fr var(--filters-width);
    gap:16px;
    margin-bottom:18px;
    align-items:center;
    width:100%;
  }

  .search-box form {
    display:flex;
    gap:12px;
    align-items:center;
    width:100%;
  }

  .search-box input[type="text"] {
    width:100%;
    height:var(--control-height);
    padding:10px 14px;
    border-radius:10px;
    border:1px solid rgba(15,36,48,0.06);
    background:var(--card);
    font-size:0.95rem;
    color:var(--primary);
    box-sizing:border-box;
  }

  .filters {
    display:flex;
    flex-direction:column;
    gap:10px;
    align-items:stretch;
  }

  .filters select,
  .filters input[type="text"] {
    height:var(--control-height);
    padding:8px 12px;
    border-radius:10px;
    border:1px solid rgba(15,36,48,0.06);
    background:var(--card);
    font-size:0.95rem;
    color:var(--primary);
    box-sizing:border-box;
  }

  .filters-row {
    display:flex;
    gap:10px;
    align-items:center;
    justify-content:flex-end;
  }

  .btn {
    padding:8px 14px;
    border-radius:10px;
    border:none;
    cursor:pointer;
    font-weight:700;
    font-size:0.95rem;
    display:inline-flex;
    align-items:center;
    gap:8px;
  }
  .btn-primary { background:var(--primary); color:#fff; }
  .btn-ghost { background:#fff; border:1px solid rgba(15,36,48,0.06); color:var(--primary); padding:9px 12px; }
  .btn-ghost:hover { box-shadow:0 6px 14px rgba(15,36,48,0.03); }
  .btn-danger { background:var(--danger); color:#fff; padding:8px 12px; border-radius:8px; }

  .card {
    background:var(--card);
    border-radius:var(--radius);
    padding:0;
    box-shadow: var(--shadow);
    border:1px solid rgba(15,36,48,0.03);
    overflow:hidden;
  }

  .card-header {
    padding:18px;
    border-bottom:1px solid rgba(15,36,48,0.03);
    display:flex;
    justify-content:space-between;
    align-items:center;
  }
  .card-header h3 { margin:0; font-size:1.05rem; font-weight:800; color:var(--primary) }
  .card-body { padding:14px 18px; }

  table.users-table {
    width:100%;
    border-collapse:collapse;
    font-size:0.95rem;
    color:var(--primary);
  }
  table.users-table thead th {
    text-align:left;
    padding:12px 10px;
    color:var(--muted);
    font-weight:700;
    border-bottom:1px solid rgba(15,36,48,0.04);
  }
  table.users-table tbody td {
    padding:12px 10px;
    vertical-align:middle;
    border-bottom:1px solid rgba(15,36,48,0.03);
  }
  table.users-table tbody tr:hover {
    background: linear-gradient(90deg, rgba(11,122,132,0.02), rgba(15,36,48,0.01));
  }

  .role-pill {
    display:inline-block;
    padding:6px 10px;
    border-radius:999px;
    font-weight:800;
    font-size:0.78rem;
    color:#fff;
  }
  .role-admin { background: linear-gradient(90deg,var(--accent),var(--primary)); }
  .role-miembro { background: #0b8c6d; }
  .role-supervisor { background: #6b7280; }

  .actions a, .actions form { display:inline-block; vertical-align:middle; margin-right:8px; }
  .actions a.edit { color:var(--accent); text-decoration:none; font-weight:700; padding:6px 10px; border-radius:8px; background:transparent; }
  .actions form .del { background:transparent; border:none; color:var(--danger); font-weight:700; cursor:pointer; padding:6px 10px; border-radius:8px; }

  .empty-row { text-align:center; padding:18px; color:var(--muted) }

  .pagination-wrap { display:flex; justify-content:flex-end; padding:12px 18px; border-top:1px solid rgba(15,36,48,0.03); background:transparent }

  /* Responsive: collapse to single column on small screens */
  @media (max-width: 900px) {
    .controls-row { grid-template-columns: 1fr; }
    .filters { flex-direction:row; gap:8px; flex-wrap:wrap; justify-content:space-between; }
    .filters select, .filters input[type="text"] { min-width:120px; flex:1; }
  }

  /* Mobile view: friendly list */
  @media (max-width: 720px) {
    table.users-table { width:100%; border:0; }
    table.users-table thead { display:none; }
    table.users-table tbody { display:flex; flex-direction:column; gap:12px; }
    table.users-table tbody tr {
      display:block;
      padding:12px;
      border-radius:10px;
      background:var(--card);
      box-shadow:0 6px 18px rgba(15,36,48,0.03);
      border:1px solid rgba(15,36,48,0.03);
    }
    table.users-table tbody td {
      display:flex;
      justify-content:space-between;
      padding:8px 6px;
      border-bottom:1px solid rgba(15,36,48,0.04);
    }
    table.users-table tbody td:last-child { border-bottom:0; }
    table.users-table tbody td:before {
      content: attr(data-label);
      color:var(--muted);
      font-weight:700;
      margin-right:12px;
      flex:0 0 45%;
      text-align:left;
    }
    table.users-table tbody td .value {
      flex:1;
      text-align:right;
      color:var(--primary);
    }

    .actions { display:flex; gap:8px; justify-content:flex-end; margin-top:8px; }
  }
</style>
@endpush

@section('hero')
  <div class="hero-card">
    <div class="hero-left">
      <span class="hero-chip">Administración</span>
      <h2 class="hero-title">Usuarios</h2>
      <p class="hero-sub">Gestiona usuarios del sistema.</p>
    </div>

    @if(auth()->user()->isAdmin())
      <div>
        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">Nuevo</a>
      </div>
    @endif
  </div>
@endsection

@section('content')
  <div class="users-wrap">
    {{-- Filtros / Buscador --}}
    <div class="controls-row" role="search" aria-label="Filtros de usuarios">
      <div class="search-box">
        <form method="GET" action="{{ route('usuarios.index') }}" id="user-filters" style="display:flex;gap:12px;width:100%;align-items:center">
          <input type="text" name="q" placeholder="Buscar (nombre, CI, logia, valle)" value="{{ request('q') }}" aria-label="Buscar usuarios">
          {{-- keep submit in filters column for desktop; include hidden submit for accessibility on enter --}}
          <button type="submit" class="btn" style="display:none">Buscar</button>
        </form>
      </div>

      <div class="filters" aria-hidden="false">
        <form method="GET" action="{{ route('usuarios.index') }}" id="filters-form" style="display:flex;flex-direction:column;gap:10px">
          <div style="display:flex;gap:10px">
            <select name="rol" aria-label="Filtrar por rol" style="min-width:140px">
              <option value="">Rol: Todos</option>
              <option value="admin" {{ request('rol') === 'admin' ? 'selected' : '' }}>Admin</option>
              <option value="miembro" {{ request('rol') === 'miembro' ? 'selected' : '' }}>Miembro</option>
              <option value="supervisor" {{ request('rol') === 'supervisor' ? 'selected' : '' }}>Supervisor</option>
            </select>

            <input type="text" name="logia" placeholder="Logia" value="{{ request('logia') }}" aria-label="Filtrar por logia">
          </div>

          <div style="display:flex;gap:10px;align-items:center;">
            <input type="text" name="valle" placeholder="Valle" value="{{ request('valle') }}" aria-label="Filtrar por valle" style="flex:1">
            <div class="filters-row" style="margin-left:6px">
              <button type="submit" class="btn btn-ghost">Filtrar</button>
              @if(request()->anyFilled(['q','rol','logia','valle']))
                <a href="{{ route('usuarios.index') }}" class="btn btn-ghost">Limpiar</a>
              @endif
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="card" role="region" aria-label="Listado de usuarios">
      <div class="card-header">
        <h3>Listado</h3>
        <div style="color:var(--muted);font-size:0.9rem">{{ $users->total() ?? $users->count() }} usuarios</div>
      </div>

      <div class="card-body">
        @if($users->count() === 0)
          <div class="empty-row">No hay usuarios que coincidan con los filtros.</div>
        @else
          <div style="overflow:auto">
            <table class="users-table" role="table" aria-label="Usuarios">
              <thead>
                <tr>
                  <th style="width:70px">ID</th>
                  <th>Nombre</th>
                  <th style="width:120px">CI</th>
                  <th style="width:160px">Logia</th>
                  <th style="width:160px">Valle</th>
                  <th style="width:140px">Rol</th>
                  <th style="width:160px">Acciones</th>
                </tr>
              </thead>

              <tbody>
                @foreach($users as $u)
                  <tr>
                    <td data-label="ID"><span class="value">{{ $u->id }}</span></td>
                    <td data-label="Nombre"><span class="value">{{ $u->nombre }} {{ $u->apellido }}</span></td>
                    <td data-label="CI"><span class="value">{{ $u->ci }}</span></td>
                    <td data-label="Logia"><span class="value">{{ $u->logia ?? '-' }}</span></td>
                    <td data-label="Valle"><span class="value">{{ $u->valle ?? '-' }}</span></td>
                    <td data-label="Rol">
                      @php $rol = strtolower($u->rol ?? 'miembro'); @endphp
                      <span class="role-pill {{ $rol === 'admin' ? 'role-admin' : ($rol === 'supervisor' ? 'role-supervisor' : 'role-miembro') }}">
                        {{ strtoupper($u->rol ?? 'MIEMBRO') }}
                      </span>
                    </td>
                    <td data-label="Acciones" class="actions">
                      <a href="{{ route('usuarios.edit', $u) }}" class="edit" aria-label="Editar usuario">Editar</a>

                      @if(auth()->user()->isAdmin() && strtolower($u->rol ?? '') !== 'admin')
                        <form action="{{ route('usuarios.destroy', $u) }}" method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar usuario? Esta acción no se puede deshacer.')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="del" aria-label="Eliminar usuario">Eliminar</button>
                        </form>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="pagination-wrap">
            {{ $users->appends(request()->query())->links() }}
          </div>
        @endif
      </div>
    </div>
  </div>
@endsection
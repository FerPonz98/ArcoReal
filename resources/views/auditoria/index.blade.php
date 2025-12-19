@extends('layouts.dashboard')

@section('title', 'Auditoría — ArcoReal')

@section('content')
<style>
  :root{
    --accent:#8b0000;
    --accent-600:#6b0000;
    --muted:#6b7280;
    --card-bg:#ffffff;
    --surface:#fbfbfd;
    --radius: 14px;
  }

  .audit-wrap { max-width: 1100px; margin:18px auto; padding:0 16px; }
  .audit-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
  }
  .audit-header h1 { margin:0; font-size:1.5rem; font-weight:800; color:#0b0b0b; }

  .card {
    background: var(--card-bg);
    border-radius:var(--radius);
    padding:20px;
    box-shadow:0 18px 50px rgba(6,6,6,0.06);
    border:1px solid rgba(11,11,11,0.03);
    margin-bottom:16px;
  }

  .filters { display:flex; gap:12px; margin-bottom:16px; flex-wrap:wrap; }
  .filters .f { flex:1; min-width:180px; }
  .input {
    width:100%;
    padding:10px 12px;
    border-radius:10px;
    border:1px solid #eef0f3;
    font-size:0.95rem;
    outline:none;
    transition:box-shadow .12s, border-color .12s;
    background:var(--surface);
  }
  .input:focus {
    border-color:var(--accent);
    box-shadow:0 12px 30px rgba(139,0,0,0.06);
    background:#fff;
  }

  .btn {
    padding:10px 14px;
    border-radius: 10px;
    border:none;
    cursor:pointer;
    font-weight:800;
    background:linear-gradient(180deg,var(--accent),var(--accent-600));
    color:#fff;
    box-shadow:0 12px 30px rgba(139,0,0,0.12);
    transition:transform .06s;
  }
  .btn:active { transform:translateY(1px); }
  .btn.secondary {
    background:transparent;
    border:1px solid #e6eef3;
    color:#0b0b0b;
    font-weight:700;
    box-shadow:none;
  }

  .table { width:100%; border-collapse:collapse; background:#fff; border-radius:10px; overflow:hidden; }
  .table thead th {
    background:#fbfbfd;
    padding: 12px;
    text-align:left;
    font-weight:700;
    border-bottom:1px solid #f1f5f9;
  }
  .table tbody td {
    padding:12px;
    border-bottom: 1px solid #f7f9fb;
  }
  .table tbody tr:hover { background:#fafbfc; }

  .badge {
    display:inline-block;
    padding:4px 8px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight:700;
  }
  .badge.pending { background:#fef3c7; color:#92400e; }
  .badge.handled { background:#d1fae5; color:#065f46; }

  .alert {
    padding:12px;
    border-radius: 10px;
    margin-bottom:14px;
    font-weight:600;
  }
  .alert-success {
    background:#d1fae5;
    color:#065f46;
    border: 1px solid #a7f3d0;
  }

  @media (max-width:768px){
    .audit-header { flex-direction:column; gap:12px; align-items:flex-start; }
  }
</style>

<div class="audit-wrap">
  <div class="audit-header">
    <h1>Auditoría de eventos</h1>
  </div>

  @if(session('success'))
    <div class="alert alert-success" role="alert">
      {{ session('success') }}
    </div>
  @endif

  <div class="card">
    <form method="GET" action="{{ route('auditoria.index') }}">
      <div class="filters">
        <div class="f">
          <input type="text" name="q" value="{{ $q ??  '' }}" class="input" placeholder="Buscar acción, IP, meta... ">
        </div>
        <div class="f">
          <input type="text" name="action" value="{{ $action ?? '' }}" class="input" placeholder="Acción específica (ej.  login. success)">
        </div>
        <div class="f">
          <select name="handled" class="input">
            <option value="">Todos los estados</option>
            <option value="0" {{ (isset($handled) && $handled === '0') ? 'selected' : '' }}>Pendientes</option>
            <option value="1" {{ (isset($handled) && $handled === '1') ? 'selected' : '' }}>Gestionados</option>
          </select>
        </div>
        <div style="min-width:160px; display:flex; gap:8px;">
          <button type="submit" class="btn">Filtrar</button>
          <a href="{{ route('auditoria.index') }}" class="btn secondary">Limpiar</a>
        </div>
      </div>
    </form>

    <table class="table" role="table" aria-label="Listado de auditoría">
      <thead>
        <tr>
          <th>ID</th>
          <th>Usuario</th>
          <th>Acción</th>
          
          <th>Fecha</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($audits as $a)
          <tr>
            <td>{{ $a->id }}</td>
            <td>{{ $a->user ?  $a->user->nombre .  ' ' . $a->user->apellido : 'Sistema' }}</td>
            <td>{{ $a->action }}</td>
           
            <td>{{ $a->created_at->format('Y-m-d H:i') }}</td>
            <td>
              @if($a->handled)
                <span class="badge handled">Gestionado</span>
              @else
                <span class="badge pending">Pendiente</span>
              @endif
            </td>
            <td style="display:flex; gap:8px;">
              <a href="{{ route('auditoria.show', $a) }}" class="btn secondary" style="padding:6px 10px; font-size:0.9rem;">Ver</a>
              @if(! $a->handled)
                <form action="{{ route('auditoria.markHandled', $a) }}" method="POST" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn" style="padding:6px 10px; font-size:0.9rem;">Marcar</button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" style="text-align:center; padding:18px; color: var(--muted);">No hay registros de auditoría</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <div style="margin-top:12px; display:flex; justify-content:flex-end;">
      {{ $audits->links() }}
    </div>
  </div>
</div>
@endsection
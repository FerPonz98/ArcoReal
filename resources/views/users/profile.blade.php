@extends('layouts.dashboard')

@section('title','Mi perfil')
@section('subtitle','Tus datos')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/arcoreal-dashboard.css') }}">
<style>
  :root{
    --primary:#0f2430;
    --muted:#6b7280;
    --accent:#0b7a84;
    --card-bg:#ffffff;
    --radius:14px;
    --avatar-letter:#b3392b;
  }

  .profile-container {
    max-width:1100px;
    margin:28px auto;
    background:var(--card-bg);
    border-radius:var(--radius);
    box-shadow:0 12px 30px rgba(15,36,48,0.06);
    padding:28px;
    border:1px solid rgba(15,36,48,0.04);
  }

  .profile-header {
    display:flex;
    gap:20px;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
  }

  .profile-avatar {
    width:110px;
    height:110px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:36px;
    font-weight:800;
    color:var(--avatar-letter);
    background:linear-gradient(135deg,#fbfcfd,#f3f6f7);
    flex-shrink:0;
    box-shadow: 0 6px 18px rgba(15,36,48,0.04);
    border:1px solid rgba(15,36,48,0.04);
  }

  .profile-info h2 {
    margin:0;
    font-size:1.6rem;
    color:var(--primary);
    letter-spacing:0.2px;
  }

  .profile-info p {
    margin:6px 0 0 0;
    color:var(--muted);
    font-size:0.98rem;
  }

  .profile-badges {
    margin-top:10px;
    display:flex;
    gap:8px;
    align-items:center;
    flex-wrap:wrap;
  }

  .badge {
    padding:6px 10px;
    border-radius:999px;
    font-weight:700;
    font-size:0.85rem;
    color:#fff;
    background:var(--primary);
  }

  .badge-muted {
    background:#6b7280;
  }

  .profile-grid {
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap:18px;
    margin-top:18px;
  }

  .field {
    background:#f8fafc;
    padding:16px;
    border-radius:10px;
    border:1px solid rgba(15,36,48,0.03);
  }

  .field label {
    display:block;
    font-weight:700;
    color:var(--primary);
    margin-bottom:8px;
    font-size:0.95rem;
  }

  .field .value {
    font-size:1.05rem;
    color:var(--primary);
    word-break:break-word;
  }

  .profile-actions {
    display:flex;
    gap:12px;
    margin-top:18px;
    flex-wrap:wrap;
  }

  .btn {
    padding:10px 14px;
    border-radius:10px;
    border:none;
    cursor:pointer;
    font-weight:700;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:8px;
  }

  .btn-edit { background:var(--primary); color:#fff; }
  .btn-back { background:#fff; border:1px solid rgba(15,36,48,0.06); color:var(--primary); }
  .btn-admin { background:var(--accent); color:#fff; }

  @media (max-width:900px) {
    .profile-grid { grid-template-columns: 1fr; }
    .profile-header { flex-direction:row; gap:14px; }
    .profile-avatar { width:90px; height:90px; font-size:28px; border-radius:12px; }
  }
</style>
@endpush

@section('content')
  @php $user = $user ?? auth()->user(); @endphp

  <div class="profile-container" role="main" aria-label="Perfil de usuario">
    <div class="profile-header">
      <div class="profile-avatar" aria-hidden="true">
        {{ strtoupper(substr($user->nombre ?? ($user->name ?? ''), 0, 1)) }}{{ strtoupper(substr($user->apellido ?? '', 0, 1)) }}
      </div>

      <div class="profile-info" style="flex:1; min-width:220px;">
        <h2>{{ ($user->nombre ?? $user->name ?? 'Usuario') }} {{ $user->apellido ?? '' }}</h2>
        <p>@if(!empty($user->logia)) Logia: {{ $user->logia }}@else Logia: - @endif</p>

        <div class="profile-badges">
          <div class="badge">{{ strtoupper($user->rol ?? 'USUARIO') }}</div>

          @if(!empty($user->valle))
            <div class="badge badge-muted">Valle: {{ $user->valle }}</div>
          @endif

          @if(!empty($user->correo))
            <div style="font-size:0.9rem;color:var(--muted)">{{ $user->correo }}</div>
          @endif
        </div>
      </div>
    </div>

    <div class="profile-grid" role="group" aria-label="Detalles del perfil">
      <div class="field" aria-label="Nombre">
        <label>Nombre</label>
        <div class="value">{{ $user->nombre ?? ($user->name ?? '-') }}</div>
      </div>

      <div class="field" aria-label="Apellido">
        <label>Apellido</label>
        <div class="value">{{ $user->apellido ?? '-' }}</div>
      </div>

      <div class="field" aria-label="CI">
        <label>CI</label>
        <div class="value">{{ $user->ci ?? '-' }}</div>
      </div>

      <div class="field" aria-label="Correo">
        <label>Correo</label>
        <div class="value">{{ $user->correo ?? '-' }}</div>
      </div>

      <div class="field" aria-label="Logia">
        <label>Logia</label>
        <div class="value">{{ $user->logia ?? '-' }}</div>
      </div>

      <div class="field" aria-label="Valle">
        <label>Valle</label>
        <div class="value">{{ $user->valle ?? '-' }}</div>
      </div>

      <div class="field" aria-label="Promedio de experiencias">
        <label>Último promedio de experiencia</label>
        <div class="value">{{ $user->ultimo_promedio_experiencia !== null ? number_format($user->ultimo_promedio_experiencia, 1) : '-' }}</div>
      </div>

      <div class="field" aria-label="Rol">
        <label>Rol</label>
        <div class="value">{{ strtoupper($user->rol ?? 'USUARIO') }}</div>
      </div>
    </div>

    <div class="profile-actions" aria-hidden="false">
      <a href="{{ route('usuarios.edit', $user->id ?? $user) }}" class="btn btn-edit" role="button">Editar perfil</a>
      <a href="{{ route('dashboard') }}" class="btn btn-back" role="button">Volver</a>
      @if(auth()->user()->isAdmin())
        <a href="{{ route('usuarios.index') }}" class="btn btn-admin" role="button">Administrar usuarios</a>
      @endif
    </div>
  </div>
@endsection
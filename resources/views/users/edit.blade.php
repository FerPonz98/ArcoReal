@extends('layouts.dashboard')

@section('title','Editar usuario')
@section('subtitle','Actualizar usuario')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/arcoreal-dashboard.css') }}">
<style>
  :root{
    --bg:#f7fafc;
    --card:#ffffff;
    --primary:#0f2430;
    --accent:#0b7a84;
    --muted:#6b7280;
    --input-border:#e6eef3;
    --radius:12px;
    --btn-radius:8px;
  }

  .edit-wrapper {
    max-width:1200px;
    margin:28px auto;
    padding:0 20px;
  }

  .card {
    background:var(--card);
    padding:28px;
    border-radius:var(--radius);
    border:1px solid var(--input-border);
    box-shadow:0 8px 24px rgba(15,36,48,0.04);
  }

  .card-header h2 {
    margin:0 0 6px;
    color:var(--primary);
    font-size:1.45rem;
  }
  .card-header p {
    margin:0 0 18px;
    color:var(--muted);
  }

  form.grid {
    display:grid;
    grid-template-columns: repeat(2, 1fr);
    gap:16px 20px;
    align-items:start;
  }

  .form-group {
    display:flex;
    flex-direction:column;
    gap:8px;
  }

  label {
    font-weight:700;
    color:var(--primary);
    font-size:0.9rem;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"],
  select {
    padding:12px 14px;
    border-radius:10px;
    border:1px solid var(--input-border);
    background: #fbfdfe;
    color:var(--primary);
    font-size:1rem;
    width:100%;
    box-sizing:border-box;
  }

  input[readonly],
  select[disabled] {
    background:#f3f6f7;
    color:var(--muted);
  }

  .full {
    grid-column: 1 / -1;
  }

  .help {
    font-size:0.85rem;
    color:var(--muted);
  }

  .actions {
    margin-top:18px;
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap:12px;
    align-items:center;
    width:100%;
  }

  .btn {
    padding:10px 18px;
    border-radius:var(--btn-radius);
    border:none;
    font-weight:700;
    cursor:pointer;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:8px;
    width:100%;
    justify-content:center;
  }

  .btn-primary { background:var(--primary); color:#fff; }
  .btn-outline {
    background:#fff;
    border:1px solid var(--input-border);
    color:var(--primary);
  }
  .btn-accent { background:var(--accent); color:#fff; }

  .note {
    font-size:0.85rem;
    color:var(--muted);
  }

  .errors {
    background:#fff5f5;
    border:1px solid #fcdada;
    color:#9b2c2c;
    padding:10px 12px;
    border-radius:8px;
    margin-bottom:12px;
  }

  @media (max-width:900px) {
    form.grid { grid-template-columns: 1fr; }
    .actions { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('hero')
  <div class="card-header" style="margin-bottom:10px">
    <h2>Editar usuario</h2>
    <p>Actualiza los datos del usuario seleccionado. Los campos deshabilitados solo pueden cambiarse por un administrador.</p>
  </div>
@endsection

@section('content')
  <div class="edit-wrapper">
    <div class="card">
      @if ($errors->any())
        <div class="errors">
          <ul style="margin:0;padding-left:18px">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('usuarios.update', $user) }}" class="grid" novalidate>
        @csrf
        @method('PUT')

        @php $me = auth()->user(); $isAdmin = $me->isAdmin(); @endphp

        <div class="form-group">
          <label for="nombre">Nombre(s) *</label>
          <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $user->nombre) }}" required>
        </div>

        <div class="form-group">
          <label for="apellido">Apellido(s)</label>
          <input id="apellido" name="apellido" type="text" value="{{ old('apellido', $user->apellido) }}">
        </div>

        <div class="form-group">
          <label for="ci">CI *</label>
          <input id="ci" name="ci" type="text" value="{{ old('ci', $user->ci) }}" {{ $isAdmin ? '' : 'readonly' }}>
          <div class="help">El CI no puede cambiarse desde esta cuenta{{ $isAdmin ? '' : ' (pídale a un administrador que lo modifique)' }}.</div>
        </div>

        <div class="form-group">
          <label for="correo">Correo *</label>
          <input id="correo" name="correo" type="email" value="{{ old('correo', $user->correo) }}" required>
        </div>

        <div class="form-group">
          <label for="logia">Logia</label>
          <input id="logia" name="logia" type="text" value="{{ old('logia', $user->logia) }}">
        </div>

        <div class="form-group">
          <label for="valle">Valle</label>
          <input id="valle" name="valle" type="text" value="{{ old('valle', $user->valle) }}">
        </div>

        <div class="form-group">
          <label for="rol">Rol *</label>
          <select id="rol" name="rol" {{ $isAdmin ? '' : 'disabled' }}>
            @php
              $roles = ['miembro' => 'Miembro', 'admin' => 'Admin', 'supervisor' => 'Supervisor'];
              $current = old('rol', $user->rol);
            @endphp
            @foreach($roles as $key => $label)
              <option value="{{ $key }}" {{ $current === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
          @unless($isAdmin)
            <div class="help">Solo un administrador puede cambiar el rol.</div>
          @endunless
        </div>

        <div class="form-group full">
          <label for="password">Password (dejar vacío para no cambiar)</label>
          <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Mínimo 8 caracteres">
          <div class="note">Si no desea cambiar la contraseña, deje este campo vacío.</div>
        </div>

        <div class="form-group full">
          <label for="password_confirmation">Confirmar password</label>
          <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
        </div>

        <div class="form-group full actions">
          <button type="submit" class="btn btn-primary">Actualizar</button>
          <a href="{{ route('dashboard') }}" class="btn btn-outline">Volver</a>
    
        </div>
      </form>
    </div>
  </div>
@endsection
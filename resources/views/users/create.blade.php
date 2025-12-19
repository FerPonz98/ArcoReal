@extends('layouts.dashboard')

@section('title','Crear usuario - ArcoReal')
@section('subtitle','Nuevo usuario')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/arcoreal-dashboard.css') }}">
<style>
  /* Estética mejorada para el formulario de creación de usuario */
  .user-card {
    background: #fff;
    padding: 22px;
    border-radius: 12px;
    border: 1px solid #e6eef3;
    box-shadow: 0 12px 30px rgba(15,36,48,0.06);
  }

  .form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px 18px;
    align-items: start;
  }

  .form-row {
    display:flex;
    flex-direction:column;
    gap:8px;
  }

  label {
    font-weight:700;
    color:#0f2430;
    font-size:0.92rem;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"],
  select {
    padding:10px 12px;
    border-radius:10px;
    border:1px solid #e6eef3;
    background:#fbfdfe;
    color:#0f2430;
    font-size:0.95rem;
    width:100%;
    box-sizing:border-box;
  }

  .help {
    font-size:0.85rem;
    color:#6b7280;
  }

  .form-actions {
    margin-top:10px;
    display:flex;
    gap:10px;
    align-items:center;
    justify-content:flex-start;
    flex-wrap:wrap;
  }

  .btn {
    padding:10px 16px;
    border-radius:10px;
    border:none;
    font-weight:700;
    cursor:pointer;
    display:inline-flex;
    align-items:center;
    gap:10px;
  }

  .btn-primary { background:#0f2430; color:#fff; }
  .btn-secondary {
    background:#fff;
    color:#0f2430;
    border:1px solid #e6eef3;
  }

  .form-footer {
    margin-left:auto;
    color:#6b7280;
    font-size:0.88rem;
  }

  /* Responsive: pasar a una columna en pantallas pequeñas */
  @media (max-width:900px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-actions { justify-content:stretch; }
    .form-footer { margin-left:0; margin-top:8px; text-align:right; width:100%; }
  }

  .error-box {
    background:#fff5f5;
    border:1px solid #f8c7c7;
    color:#7a1f1f;
    padding:12px;
    border-radius:8px;
    margin-bottom:12px;
  }
</style>
@endpush

@section('hero')
  <div style="margin-bottom:16px">
    <h2>Crear usuario — ArcoReal</h2>
    <p>Completa los campos para registrar un nuevo usuario. Los campos marcados con * son obligatorios.</p>
  </div>
@endsection

@section('content')
  <div style="max-width:980px">
    <div class="user-card">
      <form method="POST" action="{{ route('usuarios.store') }}" novalidate>
        @csrf

        @if ($errors->any())
          <div class="error-box" role="alert" aria-live="assertive">
            <ul style="margin:0;padding-left:18px">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="form-grid" role="group" aria-label="Campos de usuario">
          <div class="form-row">
            <label for="nombre">Nombre *</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre') }}" required>
          </div>

          <div class="form-row">
            <label for="apellido">Apellido</label>
            <input id="apellido" name="apellido" type="text" value="{{ old('apellido') }}">
          </div>

          <div class="form-row">
            <label for="ci">CI *</label>
            <input id="ci" name="ci" type="text" value="{{ old('ci') }}" required>
            <div class="help">El CI es obligatorio y no debe eliminarse del formulario.</div>
          </div>

          <div class="form-row">
            <label for="correo">Correo *</label>
            <input id="correo" name="correo" type="email" value="{{ old('correo') }}" required>
          </div>

          <div class="form-row">
            <label for="logia">Logia</label>
            <input id="logia" name="logia" type="text" value="{{ old('logia') }}">
          </div>

          <div class="form-row">
            <label for="valle">Valle</label>
            <input id="valle" name="valle" type="text" value="{{ old('valle') }}">
          </div>

          <div class="form-row">
            <label for="rol">Rol *</label>
            <select id="rol" name="rol" required>
              <option value="">Seleccione rol</option>
              <option value="miembro" {{ old('rol') === 'miembro' ? 'selected' : '' }}>Miembro</option>
              <option value="admin" {{ old('rol') === 'admin' ? 'selected' : '' }}>Admin</option>
              <option value="supervisor" {{ old('rol') === 'supervisor' ? 'selected' : '' }}>Supervisor</option>
            </select>
            <div class="help">El rol es obligatorio.</div>
          </div>

          {{-- removed 'empresa' field as requested (no tiene relación con el modelo) --}}
          {{-- password fields occupy full width below --}}
          <div class="form-row" style="grid-column: 1 / -1;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
              <div>
                <label for="password">Password *</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres">
              </div>
              <div>
                <label for="password_confirmation">Confirmar password *</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
              </div>
            </div>
          </div>
        </div>

        <div class="form-actions" aria-label="Acciones del formulario">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <a href="{{ route('usuarios.index') }}" class="btn btn-secondary" role="button">Cancelar</a>

          <div class="form-footer">ArcoReal — gestión de usuarios</div>
        </div>
      </form>
    </div>
  </div>
@endsection
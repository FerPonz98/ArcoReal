@php $editing = isset($user); @endphp

<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
  <div>
    <label for="nombre">Nombre *</label>
    <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $editing ? $user->nombre : '') }}" required style="width:100%;padding:8px;border:1px solid #e2e8f0;border-radius:6px">
    @error('nombre')<div class="error" style="color:#c53030;margin-top:6px">{{ $message }}</div>@enderror
  </div>

  <div>
    <label for="apellido">Apellido</label>
    <input id="apellido" name="apellido" type="text" value="{{ old('apellido', $editing ? $user->apellido : '') }}" style="width:100%;padding:8px;border:1px solid #e2e8f0;border-radius:6px">
    @error('apellido')<div class="error" style="color:#c53030;margin-top:6px">{{ $message }}</div>@enderror
  </div>

  <div>
    <label for="ci">CI *</label>
    <input id="ci" name="ci" type="text" value="{{ old('ci', $editing ? $user->ci : '') }}" required style="width:100%;padding:8px;border:1px solid #e2e8f0;border-radius:6px">
    @error('ci')<div class="error" style="color:#c53030;margin-top:6px">{{ $message }}</div>@enderror
  </div>

  <div>
    <label for="correo">Correo</label>
    <input id="correo" name="correo" type="email" value="{{ old('correo', $editing ? $user->correo : '') }}" style="width:100%;padding:8px;border:1px solid #e2e8f0;border-radius:6px">
    @error('correo')<div class="error" style="color:#c53030;margin-top:6px">{{ $message }}</div>@enderror
  </div>

  <div>
    <label for="empresa">Empresa</label>
    <input id="empresa" name="empresa" type="text" value="{{ old('empresa', $editing ? $user->empresa : '') }}" style="width:100%;padding:8px;border:1px solid #e2e8f0;border-radius:6px">
    @error('empresa')<div class="error" style="color:#c53030;margin-top:6px">{{ $message }}</div>@enderror
  </div>

  <div>
    <label for="rol">Rol *</label>
    <select id="rol" name="rol" required style="width:100%;padding:8px;border:1px solid #e2e8f0;border-radius:6px">
      <option value="">-- Selecciona --</option>
      <option value="admin" {{ old('rol', $editing ? $user->rol : '')=='admin' ? 'selected' : '' }}>Admin</option>
      <option value="usuario" {{ old('rol', $editing ? $user->rol : '')=='usuario' ? 'selected' : '' }}>Usuario</option>
    </select>
    @error('rol')<div class="error" style="color:#c53030;margin-top:6px">{{ $message }}</div>@enderror
  </div>

  <div>
    <label for="password">{{ $editing ? 'Password (dejar vacío para no cambiar)' : 'Password *' }}</label>
    <input id="password" name="password" type="password" {{ $editing ? '' : 'required' }} style="width:100%;padding:8px;border:1px solid #e2e8f0;border-radius:6px">
    <small style="display:block;color:#6b7280;margin-top:6px">Mínimo 8 caracteres</small>
    @error('password')<div class="error" style="color:#c53030;margin-top:6px">{{ $message }}</div>@enderror
  </div>

  <!-- Confirmación de contraseña (requerida en create; opcional en update si se deja vacío) -->
  <div>
    <label for="password_confirmation">{{ $editing ? 'Confirmar password (si cambias)' : 'Confirmar password *' }}</label>
    <input id="password_confirmation" name="password_confirmation" type="password" {{ $editing ? '' : 'required' }} style="width:100%;padding:8px;border:1px solid #e2e8f0;border-radius:6px">
  </div>
</div>
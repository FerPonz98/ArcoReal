@extends('layouts.dashboard')

@section('title', 'Configuración — ArcoReal')

@section('content')
<style>
  :root{
    --accent: #0b7a84;
    --accent-600: #075a60;
    --muted: #6b7280;
    --card-bg: #ffffff;
    --surface: #fbfbfd;
    --radius: 14px;
  }

  .settings-wrap { max-width: 900px; margin:18px auto; padding:0 16px; }
  .settings-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:18px;
  }
  .settings-header h1 { margin: 0; font-size:1.5rem; font-weight:800; color:#0b0b0b; }

  .card {
    background:var(--card-bg);
    border-radius:var(--radius);
    padding:20px;
    box-shadow:0 18px 50px rgba(6,6,6,0.06);
    border:1px solid rgba(11,11,11,0.03);
    margin-bottom:16px;
  }

  .section-title {
    font-weight:800;
    font-size:1.1rem;
    margin-bottom:10px;
    color:#111827;
  }

  .field {
    margin-bottom:14px;
    display:flex;
    flex-direction:column;
    gap: 6px;
  }
  .field label {
    font-weight:700;
    font-size:0.9rem;
    color:#222;
  }
  .field small {
    color: var(--muted);
    font-size:0.85rem;
  }
  .input {
    width:100%;
    padding:12px 14px;
    border-radius:10px;
    border:1px solid #eef0f3;
    font-size:0.95rem;
    outline:none;
    transition:box-shadow . 12s, border-color .12s;
    background:var(--surface);
  }
  .input:focus {
    border-color: var(--accent);
    box-shadow:0 12px 30px rgba(139,0,0,0.06);
    background:#fff;
  }
  .input[type="password"] {
    font-family:monospace;
  }

  .btn {
    padding:12px 16px;
    border-radius:10px;
    border:none;
    cursor:pointer;
    font-weight:800;
    background:linear-gradient(180deg,var(--accent),var(--accent-600));
    color:#fff;
    box-shadow:0 12px 30px rgba(139,0,0,0.12);
    transition:transform .06s;
  }
  .btn:active { transform:translateY(1px); }

  .alert {
    padding:12px;
    border-radius: 10px;
    margin-bottom:14px;
    font-weight:600;
  }
  .alert-success {
    background:#d1fae5;
    color:#065f46;
    border:1px solid #a7f3d0;
  }

  @media (max-width:768px){
    .settings-header { flex-direction:column; gap:12px; align-items:flex-start; }
  }
</style>

<div class="settings-wrap">
  <div class="settings-header">
    <h1>Configuración del sistema</h1>
  </div>

  @if(session('success'))
    <div class="alert alert-success" role="alert">
      {{ session('success') }}
    </div>
  @endif

  <form method="POST" action="{{ route('settings.update') }}">
    @csrf

    <div class="card">
      <div class="section-title">Integración con LLM / Asistente</div>

      <div class="field">
        <label for="llm_api_key">API Key del proveedor LLM</label>
        <small>Clave secreta para conectar con OpenAI, Anthropic u otro proveedor (se guarda cifrada).</small>
        <input type="password" id="llm_api_key" name="llm_api_key" class="input" value="{{ $settings['llm_api_key'] ?? '' }}" placeholder="sk-... ">
      </div>

      <div class="field">
        <label for="llm_model">Modelo LLM</label>
        <small>Ejemplo: gpt-4o-mini, gpt-4o, claude-3-opus, etc.</small>
        <input type="text" id="llm_model" name="llm_model" class="input" value="{{ $settings['llm_model'] ?? 'gpt-4o-mini' }}" placeholder="gpt-4o-mini">
      </div>

      <div class="field">
        <label for="llm_endpoint">Endpoint base (opcional)</label>
        <small>URL del endpoint si usas proveedor custom.  Dejar vacío para OpenAI por defecto.</small>
        <input type="url" id="llm_endpoint" name="llm_endpoint" class="input" value="{{ $settings['llm_endpoint'] ?? '' }}" placeholder="https://api.openai.com/v1">
      </div>
    </div>

    <div class="card">
      <div class="section-title">Límites y uso</div>

      <div class="field">
        <label for="tokens_limit_user">Límite de tokens por usuario (mensual)</label>
        <small>Cantidad máxima de tokens que un usuario puede consumir al mes. </small>
        <input type="number" id="tokens_limit_user" name="tokens_limit_user" class="input" value="{{ $settings['tokens_limit_user'] ?? 100000 }}" placeholder="100000">
      </div>

      <div class="field">
        <label for="tokens_alert_threshold">Umbral de alerta (%)</label>
        <small>Enviar alerta cuando un usuario supere este porcentaje de su límite (ej.  80%).</small>
        <input type="number" id="tokens_alert_threshold" name="tokens_alert_threshold" class="input" value="{{ $settings['tokens_alert_threshold'] ?? 80 }}" placeholder="80" min="0" max="100">
      </div>

      <div class="field">
        <label for="max_concurrent_requests">Máximo de peticiones concurrentes</label>
        <small>Número máximo de peticiones simultáneas al asistente por usuario.</small>
        <input type="number" id="max_concurrent_requests" name="max_concurrent_requests" class="input" value="{{ $settings['max_concurrent_requests'] ?? 3 }}" placeholder="3" min="1">
      </div>
    </div>

    <div class="card">
      <div class="section-title">Seguridad y auditoría</div>

      <div class="field">
        <label for="audit_retention_days">Retención de logs de auditoría (días)</label>
        <small>Tiempo en días que se conservan los registros de auditoría antes de archivado/eliminación.</small>
        <input type="number" id="audit_retention_days" name="audit_retention_days" class="input" value="{{ $settings['audit_retention_days'] ?? 365 }}" placeholder="365" min="30">
      </div>

      <div class="field">
        <label for="session_timeout">Tiempo de expiración de sesión (minutos)</label>
        <small>Inactividad antes de cerrar la sesión automáticamente.</small>
        <input type="number" id="session_timeout" name="session_timeout" class="input" value="{{ $settings['session_timeout'] ?? 120 }}" placeholder="120" min="15">
      </div>
    </div>

    <div class="card">
      <div class="section-title">Experiencia del asistente</div>

      <div class="field">
        <label for="chat_welcome_message">Mensaje de bienvenida del chat</label>
        <small>Texto que verá el usuario al iniciar una conversación nueva.</small>
        <textarea id="chat_welcome_message" name="chat_welcome_message" class="input" rows="3" placeholder="Bienvenido al asistente de ArcoReal... ">{{ $settings['chat_welcome_message'] ?? 'Bienvenido al asistente de ArcoReal.  Pregunta sobre documentos, estatutos, circulares y más.' }}</textarea>
      </div>

      <div class="field">
        <label for="chat_max_history">Máximo de mensajes en historial visible</label>
        <small>Cantidad de mensajes anteriores que se muestran en el chat.</small>
        <input type="number" id="chat_max_history" name="chat_max_history" class="input" value="{{ $settings['chat_max_history'] ??  50 }}" placeholder="50" min="10">
      </div>
    </div>

    <div style="display:flex;gap:12px;justify-content:flex-end">
      <a href="{{ route('dashboard') }}" class="btn" style="background:transparent;border:1px solid #e6eef3;color:#0b0b0b;font-weight:700;box-shadow:none">Cancelar</a>
      <button type="submit" class="btn">Guardar cambios</button>
    </div>
  </form>
</div>
@endsection
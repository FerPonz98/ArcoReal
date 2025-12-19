@extends('layouts.auth-full')

@section('title', 'Iniciar sesión - ArcoReal')

@section('content')
<style>
  :root{
    --accent:#8b0000;
    --accent-dark:#6b0000;
    --muted:#6b7280;
    --card-radius:16px;
    --card-bg: #ffffff;
    --surface: #fbfbfc;
  }

  *{box-sizing:border-box}
  html,body{height:100%;margin:0;font-family:Inter,system-ui,-apple-system,'Segoe UI',Roboto,Arial;color:#0b0b0b;-webkit-font-smoothing:antialiased;background:linear-gradient(180deg,#ffffff 0%, #fffaf9 100%)}

  .page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:28px}
  .wrap{width:100%;max-width:420px;display:flex;flex-direction:column;gap:18px;align-items:center}

  .brand{display:flex;flex-direction:column;gap:12px;align-items:center;color:#0b0b0b;text-align:center}
  .brand .logo{width:96px;height:96px;border-radius:18px;display:flex;align-items:center;justify-content:center;background:rgba(139,0,0,0.06);box-shadow:0 18px 40px rgba(11,11,11,0.04);padding:10px}
  .brand .logo img{max-width:72px;max-height:72px;object-fit:contain}
  .brand h1{margin:0;font-size:1.45rem;font-weight:800;color:#0b0b0b;letter-spacing:-0.3px}

  .card{width:100%;background:var(--card-bg);border-radius:var(--card-radius);padding:20px 20px 18px;box-shadow:0 24px 60px rgba(11,11,11,0.06);border:1px solid rgba(11,11,11,0.04)}
  .card h2{margin:0;font-size:1.05rem;text-align:center;font-weight:800;color:#0b0b0b}
  .card p.sub{margin:8px 0 14px;text-align:center;color:var(--muted);font-size:0.95rem}

  .field{margin-bottom:10px;display:flex;flex-direction:column;gap:8px}
  .field label{font-weight:700;font-size:0.9rem;color:#222}
  .input{width:100%;padding:12px 14px;border-radius:10px;border:1px solid #eef0f3;background:var(--surface);font-size:0.95rem;color:#0b0b0b;outline:none;transition:box-shadow .12s,border-color .12s}
  .input:focus{border-color:var(--accent);box-shadow:0 12px 30px rgba(139,0,0,0.08);background:#fff}

  .pw-wrap{position:relative}
  .toggle{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:transparent;border:none;color:var(--accent);font-weight:700;cursor:pointer;padding:6px;font-size:0.9rem}
  .toggle:focus{outline:2px solid rgba(139,0,0,0.12);border-radius:6px}

  .row{display:flex;align-items:center;justify-content:space-between;margin-top:6px}
  .remember{display:flex;align-items:center;gap:8px;color:var(--muted);font-size:0.95rem}
  .remember input{width:16px;height:16px}

  .forgot{color:var(--accent);text-decoration:none;font-weight:700;font-size:0.92rem}

  .btn{margin-top:14px;width:100%;padding:12px;border-radius:10px;border:none;background:linear-gradient(180deg,var(--accent),var(--accent-dark));color:#fff;font-weight:800;font-size:1rem;cursor:pointer;box-shadow:0 12px 30px rgba(139,0,0,0.12);transition:transform .08s ease,box-shadow .12s}
  .btn:active{transform:translateY(1px);box-shadow:0 8px 20px rgba(139,0,0,0.14)}

  .error-box{margin-bottom:12px;padding:10px;border-radius:8px;background:#fff5f5;border:1px solid rgba(220,38,38,0.12);color:#aa1a1a;font-size:0.95rem}
  .helper{font-size:0.9rem;color:var(--muted);text-align:center;margin-top:8px}

  /* compact layout: reduce vertical space and make form feel shorter */
  @media (max-width:560px){
    .wrap{padding:12px;max-width:420px}
    .brand h1{font-size:1.25rem}
    .card{padding:16px}
  }
</style>

<div class="page" role="main" aria-label="Login ArcoReal">
  <div class="wrap">
    <div class="brand" aria-hidden="true">
      <div class="logo" aria-hidden="true">
        <img class="js-app-logo" src="{{ asset('img/logo.png') }}" alt="ArcoReal logo">
      </div>
      <h1>Bienvenido a ArcoReal</h1>
    </div>

    <div class="card" role="form" aria-labelledby="loginTitle">
      <h2 id="loginTitle">Iniciar sesión</h2>
      <p class="sub">Usa tu CI y contraseña</p>

      @if($errors->any())
        <div class="error-box" role="alert" aria-live="assertive">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" autocomplete="off">
        @csrf

        <div class="field">
          <label for="ci">CI</label>
          <input id="ci" name="ci" type="text" class="input" value="{{ old('ci') }}" placeholder="Ingresa tu CI" required autocomplete="username" inputmode="numeric" pattern="[0-9]*">
        </div>

        <div class="field">
          <label for="password">Contraseña</label>
          <div class="pw-wrap">
            <input id="password" name="password" type="password" class="input" placeholder="Ingresa tu contraseña" required autocomplete="current-password">
            <button type="button" id="togglePassword" class="toggle" aria-pressed="false" aria-label="Mostrar contraseña">Ver</button>
          </div>
        </div>

        <div class="row" style="margin-bottom:6px">
          <label class="remember">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Recuérdame
          </label>

          @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="forgot">¿Olvidaste la contraseña?</a>
          @endif
        </div>

        <button type="submit" class="btn">Acceder</button>

        <div class="helper">© {{ date('Y') }} ArcoReal</div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function(){
    const t = document.getElementById('togglePassword');
    const p = document.getElementById('password');
    if (t && p) {
      t.addEventListener('click', () => {
        const isHidden = p.type === 'password';
        p.type = isHidden ? 'text' : 'password';
        t.textContent = isHidden ? 'Ocultar' : 'Ver';
        t.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
      });
    }

    const logos = document.querySelectorAll('.js-app-logo');
    if (logos.length === 0) return;

    const candidates = [
      '{{ asset("img/logo.png") }}',
      '{{ asset("img/Logo.png") }}',
      '{{ asset("img/logo-placeholder.png") }}'
    ];

    logos.forEach(function(imgEl){
      let i = 0;
      function tryNext() {
        if (i >= candidates.length) return;
        imgEl.src = candidates[i];
        imgEl.onerror = function(){
          i++;
          tryNext();
        };
      }
      tryNext();
    });
  });
</script>
@endsection
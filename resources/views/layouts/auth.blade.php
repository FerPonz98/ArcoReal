<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', config('app.name', 'Aplicación'))</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--primary:#13283A;--secondary:#64D1FF;--accent:#F39200;--bg:#F5F7FA;--panel:#fff;--border:#E2E8F0}
    *{box-sizing:border-box}html,body{height:100%;margin:0}
    body{font-family:Inter,system-ui,Segoe UI,Roboto,Arial;background:var(--bg);color:var(--primary);}
    .wrap{min-height:100vh;display:grid;place-items:center;padding:24px}
    .card{width:100%;max-width:920px;background:var(--panel);border:1px solid var(--border);border-radius:16px;box-shadow:0 12px 28px -12px rgba(0,0,0,.18);overflow:hidden;display:grid;grid-template-columns:1.15fr .85fr}
    @media(max-width:900px){.card{grid-template-columns:1fr}}
    .hero{background:linear-gradient(135deg,#E3F2FD 0%, #64D1FF 45%, #F39200 120%);padding:28px;color:#fff;display:flex;flex-direction:column;gap:18px;justify-content:center}
    .hero img{max-width:260px;border-radius:12px;box-shadow:0 6px 14px rgba(0,0,0,.15)}
    .form{padding:28px}
    .title{margin:0 0 6px;font-size:22px}
    .subtitle{margin:0 0 16px;color:#334155}
    label{font-size:13px;font-weight:600;color:#334155;display:block;margin-bottom:6px}
    input[type="text"],input[type="password"]{width:100%;border:1px solid var(--border);border-radius:12px;padding:12px 14px;font-size:15px;outline:none}
    .row{margin-bottom:14px}
    .btn{width:100%;background:var(--primary);color:#fff;border:none;border-radius:12px;padding:12px 14px;font-weight:700;cursor:pointer}
    .btn:hover{background:#0e1f2d}
    .error{background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;border-radius:12px;padding:10px 12px;font-size:14px;margin-bottom:12px}
    .remember{display:flex;align-items:center;gap:8px;font-size:14px;color:#334155}
    .brand-name{font-size:18px;font-weight:800;line-height:1.05}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <div class="hero" aria-hidden="false">
        @if(file_exists(public_path('img/logo.png')))
          <img src="{{ asset('img/logo.png') }}" alt="{{ config('app.name', 'Aplicación') }} logo">
        @endif

        <div>
          <h2 style="margin:0 0 4px;font-size:22px;font-weight:800;" class="brand-name">
            Bienvenido a {{ config('app.name', 'Aplicación') }}
          </h2>
          <p style="margin:0;font-size:14px;opacity:.95">Accede con tu CI y contraseña para continuar.</p>
        </div>
      </div>
      <div class="form">
        @yield('content')
      </div>
    </div>
  </div>
</body>
</html>
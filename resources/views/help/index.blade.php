@extends('layouts.dashboard')

@section('title', 'Ayuda — ArcoReal')

@section('content')
<style>
  :root{
    --accent: #8b0000;
    --accent-600: #6b0000;
    --muted: #6b7280;
    --card-bg: #ffffff;
    --surface: #fbfbfd;
    --radius: 14px;
  }

  .help-wrap { max-width:1000px; margin:18px auto; padding:0 16px; }
  .help-hero {
    display:flex;
    gap:18px;
    align-items:center;
    justify-content:space-between;
    margin-bottom:18px;
  }
  .help-title {
    display:flex;
    gap:14px;
    align-items:center;
  }
  .help-title h1 { margin:0; font-size:1.5rem; letter-spacing:-0.3px; color:#0b0b0b; font-weight:800; }
  .help-sub { margin:4px 0 0; color:var(--muted); font-size:0.95rem; }

  .card {
    background: var(--card-bg);
    border-radius: var(--radius);
    padding:20px;
    box-shadow: 0 18px 50px rgba(6,6,6,0.06);
    border:1px solid rgba(11,11,11,0.03);
  }

  .search-row { display:flex; gap:12px; margin-bottom:16px; align-items:center; }
  .search-input {
    flex:1;
    padding:12px 14px;
    border-radius:10px;
    border:1px solid #eef0f3;
    font-size:0.95rem;
    outline:none;
    transition:box-shadow .12s, border-color .12s;
    background:var(--surface);
  }
  .search-input:focus { border-color:var(--accent); box-shadow:0 12px 30px rgba(139,0,0,0.06); background:#fff; }

  .btn {
    padding:10px 14px;
    border-radius:10px;
    border:none;
    cursor:pointer;
    font-weight:800;
    background: linear-gradient(180deg,var(--accent),var(--accent-600));
    color:#fff;
    box-shadow:0 12px 30px rgba(139,0,0,0.12);
  }
  .btn.secondary {
    background: transparent;
    border:1px solid #e6eef3;
    color:#0b0b0b;
    font-weight:700;
  }

  .grid {
    display:grid;
    grid-template-columns: 1fr 360px;
    gap:18px;
    margin-top:12px;
  }

  .faq-list { display:flex; flex-direction:column; gap:10px; }
  .faq-item {
    border-radius:10px;
    padding:12px;
    background: #fff;
    border:1px solid #f1f5f9;
  }
  .faq-q {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    cursor:pointer;
    font-weight:700;
    color:#111827;
  }
  .faq-q small { color:var(--muted); font-weight:600; }
  .faq-a { margin-top:10px; color:#374151; line-height:1.45; display:none; }
  .faq-item.open .faq-a { display:block; }
  .faq-item.open .faq-q .chev { transform:rotate(180deg); }

  .help-aside { display:flex; flex-direction:column; gap:12px; }
  .aside-card { padding:12px; border-radius:10px; background:#fff; border:1px solid #eef2f6; }
  .aside-title { font-weight:800; margin-bottom:6px; }
  .contact-link { color:var(--accent); font-weight:700; text-decoration:none; }

  .small-note { font-size:0.9rem; color:var(--muted); }

  @media (max-width:980px){
    .grid { grid-template-columns: 1fr; }
  }
</style>

<div class="help-wrap">
  <div class="help-hero">
    <div class="help-title">
      <div>
        <h1>Centro de ayuda — ArcoReal</h1>
        <div class="help-sub">Preguntas frecuentes, guías rápidas y acceso al asistente para miembros.</div>
      </div>
    </div>

    <div style="text-align:right">
      <a href="{{ route('consulta.index') }}" class="btn" aria-label="Abrir asistente">Abrir Asistente</a>
    </div>
  </div>

  <div class="card" role="region" aria-labelledby="help-title">
    <div style="display:flex;flex-direction:column">
      <div class="search-row" role="search">
        <input id="help-search" class="search-input" placeholder="Buscar en las preguntas frecuentes (ej. documentos, CI, asistencia)" aria-label="Buscar ayuda">
        <button id="clear-search" class="btn secondary" type="button">Limpiar</button>
      </div>

      <div class="grid">
        <div>
          <div id="faq-list" class="faq-list" aria-live="polite">
            <div class="faq-item" data-keywords="autenticacion login contraseña ci">
              <div class="faq-q" tabindex="0">
                <div>
                  1. ¿Cómo me autentico?
                  <div class="small-note">Usa tu CI y contraseña</div>
                </div>
                <div class="chev" aria-hidden="true">▾</div>
              </div>
              <div class="faq-a">
                Ingresa tu número de CI y tu contraseña en la pantalla de inicio de sesión. Si olvidaste la contraseña, usa el enlace «¿Olvidaste la contraseña?» para solicitar un restablecimiento por correo.
              </div>
            </div>

            <div class="faq-item" data-keywords="documentos subir gestionar descargar logia grado">
              <div class="faq-q" tabindex="0">
                <div>
                  2. ¿Cómo subo o gestiono documentos?
                  <div class="small-note">Subir, clasificar y aprobar</div>
                </div>
                <div class="chev" aria-hidden="true">▾</div>
              </div>
              <div class="faq-a">
                Ve a la sección <strong>Documentos</strong> y usa el botón <em>Subir</em>. Los administradores pueden aprobar, clasificar por logia o grado y editar metadatos. Los archivos se guardan en almacenamiento privado y solo usuarios autorizados pueden descargarlos.
              </div>
            </div>

            <div class="faq-item" data-keywords="asistente chat consulta IA preguntas respuestas documentos referencias">
              <div class="faq-q" tabindex="0">
                <div>
                  3. ¿Qué es el Asistente (Consulta)?
                  <div class="small-note">Chat privado con referencia documental</div>
                </div>
                <div class="chev" aria-hidden="true">▾</div>
              </div>
              <div class="faq-a">
                Es un asistente conversacional accesible desde <strong>Asistente</strong>. Responde basándose en los documentos cargados y muestra referencias a las fuentes consultadas. El uso está controlado por roles y puede registrar métricas de consumo.
              </div>
            </div>

            <div class="faq-item" data-keywords="reportes exportar csv usuarios filtros">
              <div class="faq-q" tabindex="0">
                <div>
                  4. ¿Cómo genero reportes y exportaciones?
                  <div class="small-note">Filtrado y exportación CSV</div>
                </div>
                <div class="chev" aria-hidden="true">▾</div>
              </div>
              <div class="faq-a">
                En <strong>Reportes</strong> puedes filtrar por rol, logia, valle o búsqueda libre. Usa el botón <em>Exportar CSV</em> para descargar los resultados visibles. Solo administradores tienen acceso completo a reportes avanzados.
              </div>
            </div>

            <div class="faq-item" data-keywords="auditoria logs seguimiento seguridad login descarga">
              <div class="faq-q" tabindex="0">
                <div>
                  5. Seguridad y auditoría
                  <div class="small-note">Registro de eventos y accesos</div>
                </div>
                <div class="chev" aria-hidden="true">▾</div>
              </div>
              <div class="faq-a">
                Todos los eventos críticos (logins, cambios de usuarios, subidas, descargas y consultas al asistente) quedan registrados en <strong>Auditoría</strong>. Solo administradores pueden ver y gestionar estos registros.
              </div>
            </div>

            <div class="faq-item" data-keywords="soporte contacto correo ticket ayuda">
              <div class="faq-q" tabindex="0">
                <div>
                  6. Soporte técnico
                  <div class="small-note">Contacto y apertura de tickets</div>
                </div>
                <div class="chev" aria-hidden="true">▾</div>
              </div>
              <div class="faq-a">
                Escribe a <a class="contact-link" href="mailto:soporte@arcoreal.org.bo">soporte@arcoreal.org.bo</a> o abre un ticket desde tu <strong>Perfil</strong>. Para incidencias críticas, incluye descripción, pasos para reproducir y capturas.
              </div>
            </div>
          </div>

        </div>

        <aside class="help-aside" aria-label="Recursos y contacto">
          <div class="aside-card">
            <div class="aside-title">Documentos útiles</div>
            <div class="small-note">Accede rápidamente a los documentos institucionales:</div>
            <ul style="margin-top:8px;padding-left:18px">
              <li><a href="{{ route('documentos.index') }}" class="contact-link">Estatutos y reglamentos</a></li>
              <li><a href="{{ route('documentos.index') }}" class="contact-link">Circulares y actas</a></li>
              <li><a href="{{ route('documentos.index') }}" class="contact-link">Materiales de estudio</a></li>
            </ul>
          </div>

          <div class="aside-card">
            <div class="aside-title">Soporte</div>
            <div class="small-note">Horario: Lunes a Viernes, 09:00–17:00</div>
            <div style="margin-top:8px">
              <a class="contact-link" href="mailto:soporte@arcoreal.org.bo">soporte@arcoreal.org.bo</a>
            </div>
          </div>

          <div class="aside-card">
            <div class="aside-title">¿Necesitas más ayuda?</div>
            <div class="small-note">Envía una solicitud indicando tu rol y problema. Un administrador responderá a la brevedad.</div>
          </div>
        </aside>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Accordion behavior
    document.querySelectorAll('.faq-q').forEach(function(btn){
      btn.addEventListener('click', function(){
        const item = btn.closest('.faq-item');
        item.classList.toggle('open');
      });
      btn.addEventListener('keydown', function(e){
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          btn.click();
        }
      });
    });

    // Search/filter
    const search = document.getElementById('help-search');
    const clear = document.getElementById('clear-search');
    const faqItems = Array.from(document.querySelectorAll('.faq-item'));

    function filterFaq(q) {
      const ql = q.trim().toLowerCase();
      faqItems.forEach(item => {
        const text = (item.dataset.keywords || '') + ' ' + item.querySelector('.faq-q').innerText;
        const ok = text.toLowerCase().includes(ql);
        item.style.display = ok ? '' : 'none';
        if (ok && ql.length > 0) item.classList.add('open');
        if (!ok) item.classList.remove('open');
      });
    }

    search.addEventListener('input', function(){
      filterFaq(this.value);
    });

    clear.addEventListener('click', function(){
      search.value = '';
      filterFaq('');
    });
  });
</script>
@endsection
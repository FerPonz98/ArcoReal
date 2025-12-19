@section('notifications')
  <h3 style="margin:.25rem 0 .75rem;font-size:.85rem;font-weight:600;">Notificaciones</h3>

  <div class="notification">
    <div class="notification__icon">D</div>
    <div style="flex:1;">
      <strong style="font-size:.75rem;">Documento vencido</strong>
      <p style="margin:.25rem 0 0;font-size:.65rem;color:#555;">El documento #DOC-445 ha vencido.</p>
    </div>
  </div>

  <div class="notification notification--warn">
    <div class="notification__icon">A</div>
    <div style="flex:1;">
      <strong style="font-size:.75rem;">Alta actividad</strong>
      <p style="margin:.25rem 0 0;font-size:.65rem;color:#555;">Usuarios realizan muchas consultas (pico).</p>
    </div>
  </div>

  <div class="notification">
    <div class="notification__icon">N</div>
    <div style="flex:1;">
      <strong style="font-size:.75rem;">Nuevo asociado</strong>
      <p style="margin:.25rem 0 0;font-size:.65rem;color:#555;">Se registró CI 3001 - Rol usuario.</p>
    </div>
  </div>
@endsection
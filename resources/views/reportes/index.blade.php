@extends('layouts.dashboard')

@section('title', 'Reportes')

@section('content')
<div class="container" style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
    
    <!-- Header -->
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 700; color:  #1f2937; margin-bottom:  0.5rem;">
             Reportes 
        </h1>
        <p style="color: var(--muted);">
            Visualiza y exporta datos del sistema con filtros personalizados
        </p>
    </div>

    <!-- Grid de Cards de Reportes -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
        
        <!-- Card: Reporte de Usuarios -->
        <div class="card" style="background: var(--card-bg); border-radius: var(--radius); padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 48px; height: 48px; background: linear-gradient(135deg, var(--accent) 0%, var(--accent-600) 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                    👥
                </div>
                <div>
                    <h3 style="font-size:  1.25rem; font-weight: 700; color: #1f2937; margin: 0;">Usuarios</h3>
                    <p style="color: var(--muted); font-size: 0.875rem; margin: 0;">Ver base de usuarios</p>
                </div>
            </div>

            <form action="{{ route('reportes.usuarios') }}" method="GET" style="display: flex; flex-direction: column; gap: 1rem;">
                
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Rol</label>
                    <select name="rol" style="width:  100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                        <option value="">Todos</option>
                        <option value="admin">Admin</option>
                        <option value="secretario">Secretario</option>
                        <option value="miembro">Miembro</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size:  0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Logia</label>
                    <select name="logia" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                        <option value="">Todas</option>
                        @foreach($logias as $logia)
                            <option value="{{ $logia }}">{{ $logia }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size:  0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Valle</label>
                    <select name="valle" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                        <option value="">Todos</option>
                        @foreach($valles as $valle)
                            <option value="{{ $valle }}">{{ $valle }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size:  0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Estado</label>
                    <select name="estado" style="width:  100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                        <option value="">Todos</option>
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap:  0.75rem;">
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; color:  #374151; margin-bottom:  0.5rem;">Desde</label>
                        <input type="date" name="fecha_desde" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Hasta</label>
                        <input type="date" name="fecha_hasta" style="width:  100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                    </div>
                </div>

                <button type="submit" style="width: 100%; padding: 0.75rem; background: linear-gradient(135deg, #0b7a84 0%, #075a60 100%); color: white; border: none; border-radius: 8px; font-weight: 800; font-size: 0.875rem; cursor: pointer; box-shadow: 0 4px 8px rgba(7, 90, 96, 0.18);">
                     Ver Reporte
                </button>
            </form>
        </div>

        <!-- Card: Reporte de Documentos -->
        <div class="card" style="background: var(--card-bg); border-radius: var(--radius); padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                    📄
                </div>
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin: 0;">Documentos</h3>
                    <p style="color: var(--muted); font-size: 0.875rem; margin: 0;">Ver documentos subidos</p>
                </div>
            </div>

            <form action="{{ route('reportes.documentos') }}" method="GET" style="display: flex; flex-direction: column; gap:  1rem;">
                
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Tipo</label>
                    <select name="tipo_documento" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                        <option value="">Todos</option>
                        <option value="estatuto">Estatuto</option>
                        <option value="circular">Circular</option>
                        <option value="acta">Acta</option>
                        <option value="material">Material</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Logia</label>
                    <select name="logia" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius:  8px; font-size:  0.875rem;">
                        <option value="">Todas</option>
                        @foreach($logias as $logia)
                            <option value="{{ $logia }}">{{ $logia }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size:  0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Grado</label>
                    <input type="text" name="grado" placeholder="Ej: Aprendiz, Compañero..." style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Desde</label>
                        <input type="date" name="fecha_desde" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Hasta</label>
                        <input type="date" name="fecha_hasta" style="width:  100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                    </div>
                </div>

                <button type="submit" style="width: 100%; padding: 0.75rem; background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); color: white; border:  none; border-radius: 8px; font-weight: 800; font-size: 0.875rem; cursor: pointer; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                     Ver Reporte
                </button>
            </form>
        </div>

        <!-- Card: Reporte de Auditoría -->
        <div class="card" style="background: var(--card-bg); border-radius: var(--radius); padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="display:  flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                    🔍
                </div>
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin: 0;">Auditoría</h3>
                    <p style="color: var(--muted); font-size: 0.875rem; margin: 0;">Ver logs del sistema</p>
                </div>
            </div>

            <form action="{{ route('reportes.auditoria') }}" method="GET" style="display: flex; flex-direction: column; gap: 1rem;">
                
                <div>
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color:  #374151; margin-bottom:  0.5rem;">Acción</label>
                    <select name="action" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                        <option value="">Todas</option>
                        <option value="login. success">Login exitoso</option>
                        <option value="document.uploaded">Documento subido</option>
                        <option value="document.downloaded">Documento descargado</option>
                        <option value="document.deleted">Documento eliminado</option>
                        <option value="chat.query">Consulta al asistente</option>
                        <option value="report.exported">Reporte exportado</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size:  0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Gestionado</label>
                    <select name="handled" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                        <option value="">Todos</option>
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Desde</label>
                        <input type="date" name="fecha_desde" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Hasta</label>
                        <input type="date" name="fecha_hasta" style="width:  100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                    </div>
                </div>

                <button type="submit" style="width: 100%; padding: 0.75rem; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border: none; border-radius: 8px; font-weight: 800; font-size: 0.875rem; cursor: pointer; box-shadow:  0 4px 6px rgba(245, 158, 11, 0.2);">
                     Ver Reporte
                </button>
            </form>
        </div>

        <div class="card" style="background: var(--card-bg); border-radius: var(--radius); padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                    💬
                </div>
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin: 0;">Conversaciones</h3>
                    <p style="color: var(--muted); font-size: 0.875rem; margin: 0;">Ver chats del asistente</p>
                </div>
            </div>

            <form action="{{ route('reportes.conversaciones') }}" method="GET" style="display: flex; flex-direction: column; gap: 1rem;">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Desde</label>
                        <input type="date" name="fecha_desde" style="width: 100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Hasta</label>
                        <input type="date" name="fecha_hasta" style="width:  100%; padding: 0.625rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                    </div>
                </div>

                <button type="submit" style="width: 100%; padding: 0.75rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 8px; font-weight: 800; font-size: 0.875rem; cursor: pointer; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2);">
                     Ver Reporte
                </button>
            </form>
        </div>

    </div>

    <!-- Info adicional -->
    <div style="margin-top: 2rem; padding: 1rem; background:  #eff6ff; border-left: 4px solid #3b82f6; border-radius: 8px;">
        <p style="color: #1e40af; margin:  0; font-size: 0.875rem;">
            <strong>ℹ️ Nota: </strong> Los reportes se visualizan en tablas interactivas.  Puedes exportar a CSV desde la página de cada reporte. 
        </p>
    </div>

</div>
@endsection
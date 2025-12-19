@extends('layouts.dashboard')

@section('title', 'Dashboard de Experiencia')

@section('content')
<div class="container" style="max-width: 1400px; margin: 0 auto; padding: 2rem;">
    
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; font-weight: 700; color:  #1f2937; margin-bottom: 0.5rem;">
             Experiencia de Usuario
        </h1>
        <p style="color: var(--muted);">Métricas de satisfacción del sistema</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        
        <div class="card" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border-radius: var(--radius); padding: 1.5rem; color: white; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);">
            <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Total Calificaciones</div>
            <div style="font-size: 2.5rem; font-weight: 800;">{{ $stats['total_feedback'] }}</div>
        </div>

        <div class="card" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); border-radius: var(--radius); padding: 1.5rem; color: white; box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);">
            <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Promedio General</div>
            <div style="font-size: 2.5rem; font-weight: 800;">{{ $stats['average_rating'] }} ⭐</div>
        </div>

        <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: var(--radius); padding: 1.5rem; color: white; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
            <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Usuarios Participantes</div>
            <div style="font-size: 2.5rem; font-weight: 800;">{{ $stats['total_users_participated'] }}</div>
        </div>

    </div>

    <div class="card" style="background: var(--card-bg); border-radius: var(--radius); padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin-bottom: 1.5rem;">Calificación por Módulo</h3>
        
        <div style="display: grid; gap: 1rem;">
            @foreach($stats['modules'] as $module => $data)
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 1rem; background: #f9fafb; border-radius:  8px;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: #1f2937; margin-bottom: 0.25rem;">
                            {{ ucfirst($module) }}
                        </div>
                        <div style="color: var(--muted); font-size: 0.875rem;">
                            {{ $data['count'] }} calificaciones
                        </div>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <div style="font-size: 1.5rem; font-weight: 800; color: #fbbf24;">
                            {{ $data['avg'] }}
                        </div>
                        <div style="color: #fbbf24; font-size:  1.25rem;">⭐</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card" style="background: var(--card-bg); border-radius: var(--radius); padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin-bottom: 1.5rem;">Distribución de Calificaciones</h3>
        
        @foreach($distribution as $stars => $count)
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                <div style="width: 80px; font-weight: 600; color: #374151;">
                    {{ $stars }} ⭐
                </div>
                <div style="flex: 1; height: 24px; background: #e5e7eb; border-radius: 12px; overflow: hidden;">
                    <div style="height: 100%; background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%); width:{{ $stats['total_feedback'] > 0 ? ($count / $stats['total_feedback'] * 100) : 0 }}%; transition:width 0.3s;"></div>
                </div>
                <div style="width: 60px; text-align: right; font-weight: 600; color: #6b7280;">
                    {{ $count }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="card" style="background: var(--card-bg); border-radius: var(--radius); padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h3 style="font-size: 1.25rem; font-weight: 700; color: #1f2937; margin-bottom: 1.5rem;">Últimos Comentarios</h3>
        
        @if($recentFeedback->count() > 0)
            <div style="display: grid; gap: 1rem;">
                @foreach($recentFeedback as $feedback)
                    <div style="padding: 1rem; background: #f9fafb; border-left: 4px solid {{ $feedback->rating >= 4 ? '#10b981' : ($feedback->rating == 3 ? '#fbbf24' : '#ef4444') }}; border-radius: 8px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <div style="font-weight: 600; color: #1f2937;">
                                {{ $feedback->user->nombre }} {{ $feedback->user->apellido }}
                            </div>
                            <div style="color: #fbbf24;">
                                @for($i = 1; $i <= 5; $i++)
                                    {{ $i <= $feedback->rating ? '★' : '☆' }}
                                @endfor
                            </div>
                        </div>
                        <div style="color: var(--muted); font-size: 0.875rem; margin-bottom: 0.5rem;">
                            {{ ucfirst($feedback->module) }} • {{ $feedback->created_at->diffForHumans() }}
                        </div>
                        <div style="color: #374151;">
                            "{{ $feedback->comment }}"
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p style="text-align: center; color: var(--muted); padding: 2rem;">No hay comentarios aún. </p>
        @endif
    </div>

</div>
@endsection
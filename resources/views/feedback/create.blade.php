@extends('layouts.dashboard')

@section('title', 'Calificar experiencia')

@section('content')
<div class="container" style="max-width: 900px; margin: 0 auto; padding: 1rem;">

    @if(session('success'))
        <div style="margin-bottom: 1rem; padding: 0.75rem 1rem; border-left: 4px solid #10b981; background: #ecfdf5; color: #065f46; border-radius: 8px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="margin-bottom: 1rem; padding: 0.75rem 1rem; border-left: 4px solid #ef4444; background: #fef2f2; color: #991b1b; border-radius: 8px;">
            <strong>Revisa los campos:</strong>
            <ul style="margin: 0.5rem 0 0 1rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card" style="background: var(--card-bg); border-radius: var(--radius); padding: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); display: grid; place-items: center; color: #fff; font-size: 20px;">⭐</div>
            <div>
                <h1 style="margin: 0; font-size: 1.5rem; font-weight: 800; color: #1f2937;">Calificar experiencia</h1>
                <p style="margin: 0; color: var(--muted); font-size: 0.9rem;">Comparte qué tan buena fue tu experiencia. Puedes calificar todas las veces que quieras.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('feedback.store') }}" id="lp-feedback-form" style="display: grid; gap: 1rem;">
            @csrf

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Módulo</label>
                <select name="module" required style="width: 100%; padding: 0.7rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.95rem;">
                    <option value="">Seleccionar...</option>
                    @foreach($modules as $m)
                        <option value="{{ $m }}" {{ $preselected === $m ? 'selected' : '' }}>
                            {{ ucfirst($m) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Tu calificación</label>
                <div id="lp-star-rating" style="display: flex; gap: 0.5rem; font-size: 2.25rem; cursor: pointer;">
                    <span class="lp-star" data-rating="1">☆</span>
                    <span class="lp-star" data-rating="2">☆</span>
                    <span class="lp-star" data-rating="3">☆</span>
                    <span class="lp-star" data-rating="4">☆</span>
                    <span class="lp-star" data-rating="5">☆</span>
                </div>
                <input type="hidden" name="rating" id="lp-rating-value" required>
            </div>

            <div>
                <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Comentario (opcional)</label>
                <textarea name="comment" rows="3" placeholder="Cuéntanos más sobre tu experiencia..." style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.95rem; resize: vertical;"></textarea>
            </div>

            <input type="hidden" name="page_url" value="{{ url()->current() }}">

            <div style="display: flex; gap: 0.75rem; align-items: center;">
                <button type="submit" id="lp-submit-btn" style="padding: 0.8rem 1.1rem; background: linear-gradient(135deg, var(--accent, #8B0000) 0%, var(--accent-600, #5a0000) 100%); color: #fff; border: none; border-radius: 8px; font-weight: 800; cursor: pointer;">
                    Enviar calificación
                </button>
                <a href="{{ route('dashboard') }}" style="color: #374151; text-decoration: none; font-weight: 600;">Volver al panel</a>
            </div>
        </form>
    </div>

    @if($last->count() > 0)
    <div class="card" style="background: var(--card-bg); border-radius: var(--radius); padding: 1.5rem; margin-top: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <h2 style="margin: 0 0 1rem 0; font-size: 1.1rem; font-weight: 800; color: #1f2937;">Tus últimas calificaciones</h2>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
                <thead>
                    <tr style="text-align: left; color: #6b7280;">
                        <th style="padding: 0.5rem;">Fecha</th>
                        <th style="padding: 0.5rem;">Módulo</th>
                        <th style="padding: 0.5rem;">Puntuación</th>
                        <th style="padding: 0.5rem;">Comentario</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($last as $f)
                        <tr style="border-top: 1px solid #e5e7eb;">
                            <td style="padding: 0.5rem;">{{ $f->created_at->format('d/m/Y H:i') }}</td>
                            <td style="padding: 0.5rem;">{{ ucfirst($f->module) }}</td>
                            <td style="padding: 0.5rem; color: #f59e0b;">
                                @for($i=1;$i<=5;$i++)
                                    {{ $i <= $f->rating ? '★' : '☆' }}
                                @endfor
                            </td>
                            <td style="padding: 0.5rem;">{{ $f->comment }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

@push('scripts')
<script>
(function() {
    let selected = 0;
    const stars = document.querySelectorAll('.lp-star');
    const input = document.getElementById('lp-rating-value');

    stars.forEach(star => {
        star.addEventListener('click', function() {
            selected = parseInt(this.dataset.rating);
            input.value = selected;
            paint(selected);
        });
        star.addEventListener('mouseenter', function() {
            paint(parseInt(this.dataset.rating));
        });
    });

    document.getElementById('lp-star-rating')?.addEventListener('mouseleave', function() {
        paint(selected);
    });

    function paint(n) {
        stars.forEach((s, i) => {
            s.textContent = (i < n) ? '★' : '☆';
            s.style.color = (i < n) ? '#fbbf24' : '#d1d5db';
        });
    }
})();
</script>
@endpush
@endsection
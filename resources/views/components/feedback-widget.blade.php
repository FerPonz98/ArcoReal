<div id="feedback-widget" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
    
    <button id="feedback-btn" onclick="openFeedbackModal()" style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, var(--accent) 0%, var(--accent-600) 100%); color: white; border: none; box-shadow: 0 4px 12px rgba(139, 0, 0, 0.3); cursor: pointer; font-size: 24px; display: flex; align-items: center; justify-content: center; transition: transform 0.2s;">
        ⭐
    </button>

    <div id="feedback-modal" style="display: none; position:  fixed; top: 0; left: 0; width: 100%; height: 100%; background:  rgba(0,0,0,0.5); z-index: 10000; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 16px; padding: 2rem; max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3 style="font-size: 1.5rem; font-weight: 700; color: #1f2937; margin: 0;">
                    ¿Cómo fue tu experiencia?
                </h3>
                <button onclick="closeFeedbackModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #6b7280;">✖</button>
            </div>

            <form id="feedback-form">
                @csrf
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">¿En qué módulo? </label>
                    <select name="module" required style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem;">
                        <option value="">Seleccionar... </option>
                        <option value="documentos">📄 Documentos</option>
                        <option value="chat">💬 Asistente IA</option>
                        <option value="reportes">📊 Reportes</option>
                        <option value="usuarios">👥 Usuarios</option>
                        <option value="general">🏠 General</option>
                    </select>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Tu calificación</label>
                    <div id="star-rating" style="display: flex; gap: 0.5rem; font-size: 2rem; cursor: pointer; justify-content: center;">
                        <span class="star" data-rating="1" style="color: #d1d5db;">☆</span>
                        <span class="star" data-rating="2" style="color: #d1d5db;">☆</span>
                        <span class="star" data-rating="3" style="color: #d1d5db;">☆</span>
                        <span class="star" data-rating="4" style="color: #d1d5db;">☆</span>
                        <span class="star" data-rating="5" style="color: #d1d5db;">☆</span>
                    </div>
                    <input type="hidden" name="rating" id="rating-value" required>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem;">Comentario (opcional)</label>
                    <textarea name="comment" rows="3" placeholder="Cuéntanos más sobre tu experiencia..." style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius:  8px; font-size:  0.875rem; resize: vertical;"></textarea>
                </div>

                <input type="hidden" name="page_url" value="{{ url()->current() }}">

                <div style="display: flex; gap: 1rem;">
                    <button type="submit" id="submit-btn" style="flex: 1; padding: 0.875rem; background: linear-gradient(135deg, var(--accent) 0%, var(--accent-600) 100%); color: white; border: none; border-radius: 8px; font-weight: 800; cursor: pointer; font-size: 0.875rem;">
                        Enviar Calificación
                    </button>
                    <button type="button" onclick="closeFeedbackModal()" style="flex: 0.4; padding: 0.875rem; background: #e5e7eb; color: #374151; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                        Cancelar
                    </button>
                </div>

            </form>

            <div id="feedback-success" style="display: none; text-align: center; padding: 2rem;">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🎉</div>
                <h3 style="font-size:  1.25rem; font-weight: 700; color: #065f46; margin-bottom: 0.5rem;">¡Gracias por tu opinión!</h3>
                <p style="color: var(--muted);">Tu feedback nos ayuda a mejorar ArcoReal. </p>
            </div>

        </div>
    </div>

</div>

<script>
let selectedRating = 0;

document.querySelectorAll('.star').forEach(star => {
    star.addEventListener('click', function() {
        selectedRating = parseInt(this.dataset.rating);
        document.getElementById('rating-value').value = selectedRating;
        
        document.querySelectorAll('.star').forEach((s, index) => {
            s.textContent = index < selectedRating ? '★' : '☆';
            s.style.color = index < selectedRating ? '#fbbf24' : '#d1d5db';
        });
    });

    star.addEventListener('mouseenter', function() {
        const rating = parseInt(this.dataset.rating);
        document.querySelectorAll('.star').forEach((s, index) => {
            s.textContent = index < rating ? '★' : '☆';
            s.style.color = index < rating ? '#fbbf24' : '#d1d5db';
        });
    });
});

document.getElementById('star-rating').addEventListener('mouseleave', function() {
    document.querySelectorAll('.star').forEach((s, index) => {
        s.textContent = index < selectedRating ? '★' : '☆';
        s.style.color = index < selectedRating ? '#fbbf24' :  '#d1d5db';
    });
});

function openFeedbackModal() {
    document.getElementById('feedback-modal').style.display = 'flex';
}

function closeFeedbackModal() {
    document.getElementById('feedback-modal').style.display = 'none';
    document.getElementById('feedback-form').reset();
    selectedRating = 0;
    document.querySelectorAll('.star').forEach(s => {
        s.textContent = '☆';
        s.style.color = '#d1d5db';
    });
    document.getElementById('feedback-success').style.display = 'none';
    document.getElementById('feedback-form').style.display = 'block';
}

document.getElementById('feedback-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const submitBtn = document.getElementById('submit-btn');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Enviando...';

    const formData = new FormData(this);

    try {
        const response = await fetch('{{ route("feedback.store") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
            }
        });

        const data = await response.json();

        if (data.success) {
            document.getElementById('feedback-form').style.display = 'none';
            document.getElementById('feedback-success').style.display = 'block';

            setTimeout(() => {
                closeFeedbackModal();
            }, 3000);
        }
    } catch (error) {
        alert('Error al enviar calificación.  Intenta nuevamente.');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Enviar Calificación';
    }
});

document.getElementById('feedback-btn').addEventListener('mouseenter', function() {
    this.style.transform = 'scale(1.1)';
});

document.getElementById('feedback-btn').addEventListener('mouseleave', function() {
    this.style.transform = 'scale(1)';
});
</script>
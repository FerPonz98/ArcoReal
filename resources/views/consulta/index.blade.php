@extends('layouts.dashboard')

@section('title','Consulta')
@section('subtitle','Chat de consulta')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/arcoreal-dashboard.css') }}">
<style>
  :root{
    --primary:#0f2430;
    --muted:#6b7280;
    --card-bg:#ffffff;
    --surface:#fbfdff;
    --radius:14px;
  }

  .consulta-wrap {
    max-width:1400px;
    width:calc(100% - 64px);
    margin:32px auto;
    display:grid;
    grid-template-columns: 320px minmax(760px, 1fr);
    gap:40px;
    align-items:start;
  }

  .conversations {
    background: var(--card-bg);
    border-radius: var(--radius);
    padding:16px;
    box-shadow: 0 12px 30px rgba(15,36,48,0.06);
    border: 1px solid rgba(15,36,48,0.04);
  }

  .conversations .header { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px; }
  .conversations .title { font-weight:800; font-size:1.05rem; color:var(--primary) }
  .conversations .count { font-size:0.9rem; color:var(--muted) }

  .conversations .actions { display:flex; gap:8px; align-items:center }
  .btn { padding:8px 12px; border-radius:10px; border:none; cursor:pointer; font-weight:700; font-size:0.95rem }
  .btn-primary { background:var(--primary); color:#fff }
  .btn-ghost { background:transparent; border:1px solid rgba(15,36,48,0.06); color:var(--primary) }

  .conv-list { max-height:760px; overflow:auto; display:flex; flex-direction:column; gap:12px; padding-right:6px; }

  .conv-item {
    display:flex; justify-content:space-between; align-items:center; gap:12px;
    padding:12px; border-radius:12px; background:var(--surface); border:1px solid rgba(15,36,48,0.03);
  }
  .conv-item.active { box-shadow: 0 6px 18px rgba(15,36,48,0.04); background:#fff; outline: 3px solid rgba(15,36,48,0.03); }

  .conv-left { display:flex; gap:12px; align-items:center; min-width:0 }
  .avatar { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-weight:800; color:#fff; background:linear-gradient(135deg,#0b7a84,#0f2430); flex:0 0 48px }
  .conv-meta { display:flex; flex-direction:column; min-width:0 }
  .conv-title { font-weight:700; color:var(--primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:180px }
  .conv-last { font-size:0.85rem; color:var(--muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:220px }

  .conv-actions { display:flex; gap:8px; align-items:center }
  .icon-btn { background:transparent; border:1px solid rgba(15,36,48,0.06); padding:6px 8px; border-radius:8px; cursor:pointer; font-weight:700 }

  .chat {
    background: var(--card-bg);
    border-radius: var(--radius);
    padding:18px;
    box-shadow: 0 12px 30px rgba(15,36,48,0.06);
    border: 1px solid rgba(15,36,48,0.04);
    display:flex; flex-direction:column; gap:12px;
  }

  .chat-header { display:flex; justify-content:space-between; align-items:center; gap:12px }
  .chat-title { font-weight:800; color:var(--primary); font-size:1.1rem }
  .chat-sub { color:var(--muted); font-size:0.95rem }

  .messages {
    background: linear-gradient(180deg,#ffffff,#fbfdff);
    border-radius:10px;
    padding:18px;
    min-height:420px;
    max-height:640px;
    overflow:auto;
    display:flex; flex-direction:column; gap:12px;
    border:1px solid rgba(15,36,48,0.03);
  }

  .msg-user { align-self:flex-end; background:var(--primary); color:#fff; padding:12px 16px; border-radius:16px; max-width:78%; word-wrap:break-word; box-shadow: 0 4px 12px rgba(15,36,48,0.06) }
  .msg-bot  { align-self:flex-start; background:#f7f9fa; color:var(--primary); padding:12px 16px; border-radius:16px; max-width:78%; word-wrap:break-word; border:1px solid rgba(15,36,48,0.03) }

  .chat-footer { display:flex; gap:12px; align-items:center; margin-top:6px }
  .chat-input { flex:1; display:flex; gap:8px; align-items:center }
  .chat-input input { width:100%; padding:12px 14px; border-radius:12px; border:1px solid rgba(15,36,48,0.06); font-size:1rem }

  .empty { color:var(--muted); padding:18px; text-align:center }

  @media (max-width: 1080px) {
    .consulta-wrap { grid-template-columns: 1fr; width:calc(100% - 32px); gap:18px }
    .conversations { order:2 }
    .chat { order:1 }
    .conv-title { max-width:160px }
    .conv-last { max-width:160px }
  }
</style>
@endpush

@section('content')
  <div class="consulta-wrap">
    <div class="conversations" role="navigation" aria-label="Conversaciones">
      <div class="header">
        <div>
          <div class="title">Conversaciones</div>
          <div class="count">{{ $conversations->count() }} · Historial guardado</div>
        </div>

        <div class="actions">
          <button id="newConvBtn" class="btn btn-primary">Nueva</button>
        </div>
      </div>

      <div id="conversationsList" class="conv-list" role="list">
        @forelse($conversations as $c)
          @php $last = $c->messages->first(); @endphp
          <div class="conv-item {{ $c->id === $conversation->id ? 'active' : '' }}" data-id="{{ $c->id }}" data-title="{{ e($c->title) }}" role="listitem">
            <div class="conv-left">
              <div class="avatar">{{ strtoupper(substr($c->title ?? 'C'.$c->id,0,1)) }}</div>
              <div class="conv-meta">
                <div class="conv-title">{{ $c->title ?? "Conversación #{$c->id}" }}</div>
                <div class="conv-last">{{ $last ? \Illuminate\Support\Str::limit($last->content, 70) : '— Sin mensajes' }}</div>
              </div>
            </div>

            <div class="conv-actions">
              <!-- eliminado: botón Abrir y botón Eliminar -->
              <button class="icon-btn btn-open" style="display:none">Abrir</button>
            </div>
          </div>
        @empty
          <div class="empty">No hay conversaciones. Crea una nueva.</div>
        @endforelse
      </div>
    </div>

    <div class="chat" aria-live="polite">
      <div class="chat-header">
        <div>
          <div class="chat-title" id="chatTitle">{{ $conversation->title ?? 'Conversación' }}</div>
          <div class="chat-sub">Selecciona una conversación o crea una nueva</div>
        </div>

        <div>
          <button id="refreshConvs" class="btn btn-ghost">Actualizar</button>
        </div>
      </div>

      <div id="messages" class="messages" aria-atomic="false">
        @foreach($messages as $m)
          @if($m->sender === 'user')
            <div class="msg-user" data-id="{{ $m->id }}">{{ $m->content }}</div>
          @else
            <div class="msg-bot" data-id="{{ $m->id }}">{{ $m->content }}</div>
          @endif
        @endforeach
      </div>

      <div class="chat-footer">
        <div class="chat-input">
          <input id="inputMessage" type="text" placeholder="Escribe tu pregunta..." autocomplete="off">
        </div>
        <button id="sendBtn" class="btn btn-primary">Enviar</button>
      </div>
    </div>
  </div>

  <script>
    const csrfToken = @json(csrf_token());
    const convsIndexUrl = @json(route('consulta.conversations.index'));
    const convsStoreUrl = @json(route('consulta.conversations.store'));
    const messagesUrl = @json(route('consulta.messages'));
    const sendUrl = @json(route('consulta.send'));

    let selectedConversation = @json($conversation->id ?? null);
    let polling = null;

    function el(sel) { return document.querySelector(sel); }
    function els(sel) { return Array.from(document.querySelectorAll(sel)); }

    async function loadConversations() {
      try {
        const res = await fetch(convsIndexUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
        if (!res.ok) return;
        const json = await res.json();
        const list = document.getElementById('conversationsList');
        list.innerHTML = '';
        if (!json.conversations || json.conversations.length === 0) {
          list.innerHTML = '<div class="empty">No hay conversaciones. Crea una nueva.</div>';
          return;
        }
        json.conversations.forEach(c => {
          const div = document.createElement('div');
          div.className = 'conv-item' + (c.id === selectedConversation ? ' active' : '');
          div.dataset.id = c.id;
          div.dataset.title = c.title ?? '';
          div.innerHTML = `<div class="conv-left">
              <div class="avatar">${escapeHtml((c.title || '').charAt(0) || 'C')}</div>
              <div class="conv-meta">
                <div class="conv-title">${escapeHtml(c.title ?? 'Conversación #' + c.id)}</div>
                <div class="conv-last">${escapeHtml(c.last_message ?? '— Sin mensajes')}</div>
              </div>
            </div>
            <div class="conv-actions">
              <!-- control oculto (sin función visible) -->
              <button class="icon-btn btn-open" style="display:none">Abrir</button>
            </div>`;
          div.addEventListener('click', () => selectConversation(c.id, c.title));
          list.appendChild(div);
        });
      } catch (e) {
        console.error(e);
      }
    }

    async function createConversation() {
      const title = prompt('Título de la conversación (opcional):');
      try {
        const res = await fetch(convsStoreUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ title })
        });
        if (!res.ok) {
          alert('Error creando conversación');
          return;
        }
        const data = await res.json();
        selectedConversation = data.conversation.id;
        await loadConversations();
        await loadMessages();
        el('#chatTitle').textContent = data.conversation.title ?? 'Conversación';
      } catch (e) {
        console.error(e);
      }
    }

    async function selectConversation(id, title = null) {
      selectedConversation = id;
      els('.conv-item').forEach(el => el.classList.remove('active'));
      const item = document.querySelector(`.conv-item[data-id="${id}"]`);
      if (item) item.classList.add('active');
      if (title) el('#chatTitle').textContent = title;
      await loadMessages();
    }

    async function loadMessages() {
      if (!selectedConversation) return;
      try {
        const res = await fetch(messagesUrl + '?conversation_id=' + selectedConversation, {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) return;
        const json = await res.json();
        const container = document.getElementById('messages');
        container.innerHTML = '';
        json.messages.forEach(m => {
          const div = document.createElement('div');
          div.dataset.id = m.id;
          div.textContent = m.content;
          div.className = m.sender === 'user' ? 'msg-user' : 'msg-bot';
          container.appendChild(div);
        });
        container.scrollTop = container.scrollHeight;
      } catch (e) {
        console.error(e);
      }
    }

    async function sendMessage() {
      const input = el('#inputMessage');
      const text = input.value.trim();
      if (!text || !selectedConversation) return;
      input.value = '';
      try {
        const res = await fetch(sendUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({ conversation_id: selectedConversation, content: text })
        });
        if (!res.ok) {
          alert('Error enviando mensaje');
          return;
        }
        await loadMessages();
        if (!polling) polling = setInterval(loadMessages, 3000);
      } catch (e) {
        console.error(e);
      }
    }

    function escapeHtml(str) {
      if (str === null || str === undefined) return '';
      return String(str).replace(/[&<>"'`=\/]/g, function (s) {
        return ({
          '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
          '/': '&#x2F;', '`': '&#x60;', '=': '&#x3D;'
        })[s];
      });
    }

    // events
    el('#newConvBtn').addEventListener('click', createConversation);
    el('#refreshConvs').addEventListener('click', loadConversations);
    el('#sendBtn').addEventListener('click', sendMessage);
    el('#inputMessage').addEventListener('keydown', (e) => { if (e.key === 'Enter') sendMessage(); });

    (async function init() {
      await loadConversations();
      await loadMessages();
      setInterval(loadConversations, 15000);
      polling = setInterval(loadMessages, 4000);
    })();
  </script>
@endsection
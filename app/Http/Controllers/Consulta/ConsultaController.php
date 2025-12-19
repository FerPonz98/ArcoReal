<?php

namespace App\Http\Controllers\Consulta;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class ConsultaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['webhook']);
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $conversation = Conversation::firstOrCreate(
            ['user_id' => $user->id],
            ['title' => 'Chat de ' . ($user->nombre ?? $user->email ??  $user->id)]
        );

        $conversations = Conversation::where('user_id', $user->id)
            ->with(['messages' => function ($q) {
                $q->latest()->limit(1);
            }])
            ->orderBy('updated_at', 'desc')
            ->get();

        $messages = $conversation->messages()->orderBy('created_at', 'asc')->get();

        return view('consulta.index', compact('conversation', 'conversations', 'messages'));
    }

    public function conversations(Request $request): JsonResponse
    {
        $user = $request->user();

        $conversations = Conversation::where('user_id', $user->id)
            ->with(['messages' => function ($q) {
                $q->latest()->limit(1);
            }])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($c) {
                $last = $c->messages->first();
                return [
                    'id' => $c->id,
                    'title' => $c->title,
                    'updated_at' => $c->updated_at->toDateTimeString(),
                    'last_message' => $last ? mb_strimwidth($last->content, 0, 120, '...') : null,
                ];
            });

        return response()->json(['conversations' => $conversations]);
    }

    public function storeConversation(Request $request): JsonResponse
    {
        $request->validate(['title' => 'nullable|string|max:255']);

        $user = $request->user();

        $conversation = Conversation:: create([
            'user_id' => $user->id,
            'title' => $request->title ?? 'Nueva conversación',
        ]);

        return response()->json(['conversation' => $conversation], 201);
    }

    public function messages(Request $request): JsonResponse
    {
        $request->validate(['conversation_id' => 'required|exists: conversations,id']);

        $messages = Message::where('conversation_id', $request->conversation_id)
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json(['messages' => $messages]);
    }

    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'conversation_id' => 'required|exists: conversations,id',
            'content' => 'required|string|max:5000',
        ]);

        $conversation = Conversation::findOrFail($request->conversation_id);

        $userMessage = Message::create([
            'conversation_id' => $conversation->id,
            'sender' => 'user',
            'content' => $request->content,
        ]);

        $conversation->touch();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'chat. query',
            'ip' => null,  
            'meta' => json_encode([
                'conversation_id' => $conversation->id,
                'message_id' => $userMessage->id,
                'query_preview' => mb_strimwidth($request->content, 0, 100, '...'), 
                'query_length' => mb_strlen($request->content),
                'timestamp' => now()->toDateTimeString(),
            ]),
        ]);

        $n8nUrl = config('services.n8n.webhook_url') ?? env('N8N_WEBHOOK_URL');

        if ($n8nUrl) {
            try {
                Http::timeout(10)->post($n8nUrl, [
                    'conversation_id' => $conversation->id,
                    'user_id' => $request->user()->id,
                    'content' => $request->content,
                ]);
            } catch (\Throwable $e) {
                \Log::error('Error enviando a n8n: ' . $e->getMessage());
            }
        }

        return response()->json(['status' => 'ok', 'user_message' => $userMessage]);
    }

    public function webhook(Request $request): JsonResponse
    {
        $secret = env('N8N_SECRET');
        $header = $request->header('X-N8N-SECRET');

        if (!$secret || $header !== $secret) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'content' => 'required|string',
        ]);

        $conversation = Conversation::findOrFail($request->conversation_id);

        $botMessage = Message::create([
            'conversation_id' => $conversation->id,
            'sender' => 'bot',
            'content' => $request->content,
            'meta' => $request->input('meta', null),
        ]);

        $conversation->touch();

        return response()->json(['status' => 'ok', 'bot_message' => $botMessage]);
    }

    public function destroyConversation(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();

        if ($conversation->user_id !== $user->id) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $conversation->delete();

        return response()->json(['status' => 'ok', 'message' => 'Conversación eliminada']);
    }
}
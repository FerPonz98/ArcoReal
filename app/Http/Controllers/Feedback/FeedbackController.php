<?php

namespace App\Http\Controllers\Feedback;

use App\Http\Controllers\Controller;
use App\Models\UserFeedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function create(Request $request)
    {
        $modules = ['documentos', 'chat', 'reportes', 'usuarios', 'general'];

        $preselected = $request->query('module');
        if (!in_array($preselected, $modules, true)) {
            $preselected = null;
        }

        // últimas calificaciones del usuario
        $last = UserFeedback::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('feedback.create', compact('modules', 'preselected', 'last'));
    }

    // Guardar calificación (desde LP o widget)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'module'   => 'required|string|in:documentos,chat,reportes,usuarios,general',
            'rating'   => 'required|integer|min:1|max:5',
            'comment'  => 'nullable|string|max:500',
            'page_url' => 'nullable|string|max:255',
        ]);

        UserFeedback::create([
            'user_id'  => $request->user()->id,
            'module'   => $validated['module'],
            'rating'   => $validated['rating'],
            'comment'  => $validated['comment'] ?? null,
            'page_url' => $validated['page_url'] ?? $request->header('Referer'),
            'ip'       => $request->ip(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => '¡Gracias por tu calificación!']);
        }

        return redirect()->route('feedback.create')->with('success', '¡Gracias por tu calificación!');
    }
    public function dashboard(Request $request)
    {
        if (! $request->user() || !method_exists($request->user(), 'isAdmin') || ! $request->user()->isAdmin()) {
            abort(403, 'No autorizado.');
        }

        $stats = [
            'total_feedback'           => UserFeedback::count(),
            'average_rating'           => round(UserFeedback::avg('rating') ?? 0, 2),
            'total_users_participated' => UserFeedback::distinct('user_id')->count(),
            'modules' => [
                'documentos' => [
                    'avg'   => round(UserFeedback::where('module', 'documentos')->avg('rating') ?? 0, 2),
                    'count' => UserFeedback::where('module', 'documentos')->count(),
                ],
                'chat' => [
                    'avg'   => round(UserFeedback::where('module', 'chat')->avg('rating') ?? 0, 2),
                    'count' => UserFeedback::where('module', 'chat')->count(),
                ],
                'reportes' => [
                    'avg'   => round(UserFeedback::where('module', 'reportes')->avg('rating') ?? 0, 2),
                    'count' => UserFeedback::where('module', 'reportes')->count(),
                ],
                'usuarios' => [
                    'avg'   => round(UserFeedback::where('module', 'usuarios')->avg('rating') ?? 0, 2),
                    'count' => UserFeedback::where('module', 'usuarios')->count(),
                ],
                'general' => [
                    'avg'   => round(UserFeedback::where('module', 'general')->avg('rating') ?? 0, 2),
                    'count' => UserFeedback::where('module', 'general')->count(),
                ],
            ],
        ];

        $distribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $distribution[$i] = UserFeedback::where('rating', $i)->count();
        }

        $recentFeedback = UserFeedback::with('user')
            ->whereNotNull('comment')
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();

        return view('feedback.dashboard', compact('stats', 'distribution', 'recentFeedback'));
    }
}
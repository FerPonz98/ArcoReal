<?php

namespace App\Http\Controllers\Auditoria;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AuditController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function authorizeAdmin($user): void
    {
        if (! $user || ! method_exists($user, 'isAdmin') || ! $user->isAdmin()) {
            abort(403);
        }
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request->user());

        $q = $request->query('q');
        $query = AuditLog::with(['user', 'handler'])->latest();

        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('action', 'like', "%{$q}%")
                  ->orWhere('ip', 'like', "%{$q}%")
                  ->orWhere('meta', 'like', "%{$q}%");
            });
        }

        $audits = $query->paginate(25)->appends($request->query());

        return view('auditoria.index', compact('audits', 'q'));
    }

    public function show(AuditLog $audit): View
    {
        $this->authorizeAdmin(auth()->user());

        return view('auditoria.show', compact('audit'));
    }

    public function markHandled(Request $request, AuditLog $audit): RedirectResponse
    {
        $this->authorizeAdmin($request->user());

        $audit->handled = true;
        $audit->handled_by = $request->user()->id;
        $audit->save();

        return redirect()->back()->with('success', 'Registro marcado como gestionado.');
    }
}
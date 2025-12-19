<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function authorizeAdmin($user): void
    {
        if (! $user || ! method_exists($user, 'isAdmin') || ! $user->isAdmin()) {
            abort(403, 'No autorizado.');
        }
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request->user());

        $settingsRaw = Setting::orderBy('key')->get();
        $settings = $settingsRaw->pluck('value', 'key')->toArray();

        $settingsWithMeta = $settingsRaw->keyBy('key')->toArray();

        return view('settings.index', compact('settings', 'settingsWithMeta'));
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorizeAdmin($request->user());

        $data = $request->except(['_token', '_method']);

        $changes = [];
        foreach ($data as $key => $value) {
            $old = Setting::get($key);
            Setting::set($key, $value);
            if ($old !== $value) {
                $changes[$key] = ['old' => $old, 'new' => $value];
            }
        }

        if (! empty($changes)) {
            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'settings. update',
                'ip' => $request->ip(),
                'meta' => json_encode(['changes' => $changes]),
            ]);
        }

        return redirect()->route('settings.index')->with('success', 'Configuración actualizada correctamente.');
    }
}
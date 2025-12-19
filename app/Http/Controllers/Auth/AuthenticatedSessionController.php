<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        // Vista de login con layout "auth" (sin navbar del dashboard)
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $user = $request->user();

        // Puedes separar por rol si quieres: admin => admin, usuario => user
        // Por simplicidad, ambos van a /dashboard y ahí se decide vista.
        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
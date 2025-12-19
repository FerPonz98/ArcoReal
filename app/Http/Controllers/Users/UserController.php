<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View|RedirectResponse
    {
        /** @var \App\Models\User|null $me */
        $me = $request->user();

        if (! $me instanceof User || ! $me->isAdmin()) {
            return redirect()->route('usuarios.profile');
        }

        $filters = $request->only(['q','rol','logia','valle']);

        $query = User::query();

        if (!empty($filters['rol'])) {
            $query->byRole($filters['rol']);
        }

        if (!empty($filters['logia'])) {
            $logia = trim($filters['logia']);
            $query->where('logia', 'like', "%{$logia}%");
        }

        if (!empty($filters['valle'])) {
            $valle = trim($filters['valle']);
            $query->where('valle', 'like', "%{$valle}%");
        }

        if (!empty($filters['q'])) {
            $q = trim($filters['q']);

            $query->where(function ($sub) use ($q) {
                $sub->where('nombre', 'like', "%{$q}%")
                    ->orWhere('apellido', 'like', "%{$q}%")
                    ->orWhere('correo', 'like', "%{$q}%")
                    ->orWhere('ci', 'like', "%{$q}%")
                    ->orWhere('logia', 'like', "%{$q}%")
                    ->orWhere('valle', 'like', "%{$q}%");
            });
        }

        $users = $query->orderBy('id','desc')
            ->paginate(10)
            ->appends(array_filter($filters, fn($v) => $v !== null && $v !== ''));

        return view('users.index', compact('users','filters'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Prevención: si ya existe CI o correo devolver error amigable
        if (!empty($data['ci']) && User::where('ci', $data['ci'])->exists()) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['ci' => 'El CI ya existe. Por favor utiliza otro.']);
        }

        if (!empty($data['correo']) && User::where('correo', $data['correo'])->exists()) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['correo' => 'El correo ya está registrado.']);
        }

        if (isset($data['rol'])) {
            $data['rol'] = strtolower(trim($data['rol']));
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        User::create($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function profile(Request $request): View
    {
        $user = $request->user();
        return view('users.profile', compact('user'));
    }

    public function edit(User $user): View|RedirectResponse
    {
        /** @var \App\Models\User|null $me */
        $me = auth()->user();

        if (! $me instanceof User) {
            return redirect()->route('usuarios.profile');
        }

        if (! $me->isAdmin() && $me->id !== $user->id) {
            return redirect()->route('usuarios.edit', $me);
        }

        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        /** @var \App\Models\User|null $me */
        $me = auth()->user();

        if (! $me instanceof User) {
            abort(403, 'No autorizado.');
        }

        if (! $me->isAdmin() && $me->id !== $user->id) {
            abort(403, 'No autorizado.');
        }

        $data = $request->validated();

        // Si no es admin, quitar campos protegidos
        if (! $me->isAdmin()) {
            unset($data['rol']);
            unset($data['ci']);
        } else {
            // si es admin, normalizar rol y verificar CI único
            if (isset($data['rol'])) {
                $data['rol'] = strtolower(trim($data['rol']));
            }
            if (isset($data['ci']) && User::where('ci', $data['ci'])->where('id', '!=', $user->id)->exists()) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors(['ci' => 'El CI ya existe en otro usuario.']);
            }
            if (isset($data['correo']) && User::where('correo', $data['correo'])->where('id', '!=', $user->id)->exists()) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->withErrors(['correo' => 'El correo ya está registrado en otro usuario.']);
            }
        }

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return redirect()->route('usuarios.index')->with('success','Usuario actualizado.');
    }

    public function destroy(User $user): RedirectResponse
    {
        /** @var \App\Models\User|null $me */
        $me = auth()->user();

        if (! $me instanceof User || ! $me->isAdmin()) {
            abort(403, 'No autorizado.');
        }

        if (strtolower($user->rol ?? '') === 'admin') {
            return redirect()->route('usuarios.index')->with('error', 'No se puede eliminar un administrador.');
        }

        $user->delete();

        return redirect()->route('usuarios.index')->with('success','Usuario eliminado.');
    }

    /**
     * Endpoint JSON para comprobar por AJAX si un CI existe.
     * Parámetros:
     *  - ci (required)
     *  - exclude_id (optional) -> id a ignorar (útil en edición)
     */
    public function checkCi(Request $request)
    {
        $ci = (string) $request->query('ci', '');
        $exclude = $request->query('exclude_id');

        if ($ci === '') {
            return response()->json(['exists' => false]);
        }

        $query = User::where('ci', $ci);
        if (!empty($exclude)) {
            $query->where('id', '!=', (int) $exclude);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }
}
<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Services\Users\ExperienceService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ExperienceController extends Controller
{
    public function __construct(private ExperienceService $expService) {}

    public function show(Request $request): View
    {
        $user = $request->user();
        $recent = $this->expService->recentFor($user);
        $globalAvg = $this->expService->globalAverage();
        $distribution = $this->expService->distribution();

        return view('users.experience', compact('user','recent','globalAvg','distribution'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'score' => ['required','integer','min:1','max:5'],
            'comentario' => ['nullable','string','max:2000'],
        ]);

        $user = $request->user();
        $this->expService->createFor($user, (int)$request->score, $request->comentario);

        return redirect()->route('usuarios.experience.show')->with('status','¡Gracias por tu valoración!');
    }
}
<?php

namespace App\Http\Services\Users;

use App\Models\Experiencia;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ExperienceService
{
    public function createFor(User $user, int $score, ?string $comentario): Experiencia
    {
        $exp = $user->experiencias()->create([
            'score' => $score,
            'comentario' => $comentario,
        ]);

        // Actualizar promedio del usuario
        $user->actualizarPromedioExperiencia();

        return $exp;
    }

    public function globalAverage(): ?float
    {
        return (float) Experiencia::avg('score');
    }

    public function recentFor(User $user, int $limit = 10)
    {
        return $user->experiencias()->latest()->take($limit)->get();
    }

    public function distribution()
    {
        return Experiencia::select('score', DB::raw('COUNT(*) as total'))
            ->groupBy('score')
            ->orderBy('score')
            ->get();
    }
}